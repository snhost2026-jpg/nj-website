<?php

namespace app\models;

use app\components\Estimator;
use app\components\JsonFieldsTrait;
use app\components\Media;
use yii\behaviors\SluggableBehavior;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

/**
 * Service (6 core + future additions).
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $icon_svg_or_class
 * @property string|null $short_description
 * @property string|null $full_description
 * @property string|null $featured_image
 * @property string|null $deliverables_json
 * @property string|null $material_tiers_json
 * @property string|null $gallery_images_json
 * @property string|null $starting_price
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property int $sort_order
 * @property int $is_active
 *
 * @property Project[] $projects
 */
class Service extends ActiveRecord
{
    use JsonFieldsTrait;

    /** @var UploadedFile|null */
    public $featuredImageFile;
    /** @var UploadedFile[] */
    public $galleryFiles = [];
    /** @var string[] gallery paths to remove */
    public $removeGallery = [];
    /** @var string one deliverable per line */
    public $deliverablesInput;
    /** @var string "Tier: description" lines */
    public $tiersInput;

    public static function tableName(): string
    {
        return '{{%services}}';
    }

    public function behaviors(): array
    {
        return [[
            'class' => SluggableBehavior::class,
            'attribute' => 'title',
            'ensureUnique' => true,
            'immutable' => true,
        ]];
    }

    public function rules(): array
    {
        return [
            [['title', 'short_description'], 'required'],
            [['title'], 'string', 'max' => 160],
            ['slug', 'match', 'pattern' => '/^[a-z0-9\-]+$/', 'skipOnEmpty' => true],
            [['short_description'], 'string', 'max' => 500],
            [['full_description', 'icon_svg_or_class'], 'string'],
            [['starting_price'], 'number', 'min' => 0],
            [['meta_title'], 'string', 'max' => 160],
            [['meta_description'], 'string', 'max' => 320],
            [['sort_order'], 'integer'],
            [['is_active'], 'boolean'],
            [['deliverablesInput', 'tiersInput'], 'string'],
            ['removeGallery', 'each', 'rule' => ['string']],
            ['featuredImageFile', 'image', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp', 'maxSize' => 8 * 1024 * 1024],
            ['galleryFiles', 'image', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp', 'maxSize' => 8 * 1024 * 1024, 'maxFiles' => 12],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'icon_svg_or_class' => 'Icon (inline SVG markup)',
            'starting_price' => 'Starting Price (₹)',
            'deliverablesInput' => 'Deliverables (one per line)',
            'tiersInput' => 'Material Tiers (one per line — “Luxury Gold: Acrylic shutters…”)',
            'featuredImageFile' => 'Featured Image',
            'galleryFiles' => 'Add Gallery Images',
        ];
    }

    public function afterFind()
    {
        parent::afterFind();
        $this->deliverablesInput = implode("\n", $this->getDeliverables());
        $map = [];
        foreach ($this->getMaterialTiers() as $t) {
            $map[$t['name'] ?? ''] = $t['text'] ?? '';
        }
        $this->tiersInput = self::mapToLines($map);
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if ($this->deliverablesInput !== null) {
            $this->deliverables_json = self::encodeJson(self::linesToArray($this->deliverablesInput));
        }
        if ($this->tiersInput !== null) {
            $tiers = [];
            foreach (self::linesToMap($this->tiersInput) as $name => $text) {
                $tiers[] = ['name' => $name, 'text' => $text];
            }
            $this->material_tiers_json = self::encodeJson($tiers);
        }
        return true;
    }

    public function getProjects()
    {
        return $this->hasMany(Project::class, ['service_id' => 'id']);
    }

    public function getDeliverables(): array
    {
        return $this->jsonArray('deliverables_json');
    }

    public function getMaterialTiers(): array
    {
        return $this->jsonArray('material_tiers_json');
    }

    public function getGallery(): array
    {
        return $this->jsonArray('gallery_images_json');
    }

    public function getImageUrl(): string
    {
        return Media::url($this->featured_image);
    }

    public function getPriceLabel(): string
    {
        return $this->starting_price ? Estimator::inr((float) $this->starting_price) . ' onwards' : 'On request';
    }

    public function saveWithUploads(): bool
    {
        $this->featuredImageFile = UploadedFile::getInstance($this, 'featuredImageFile');
        $this->galleryFiles = UploadedFile::getInstances($this, 'galleryFiles');
        if (!$this->validate()) {
            return false;
        }
        if ($p = Media::store($this->featuredImageFile, 'services')) {
            Media::delete($this->getOldAttribute('featured_image'));
            $this->featured_image = $p;
        }
        $gallery = $this->getGallery();
        $remove = array_values(array_intersect((array) $this->removeGallery, $gallery));
        foreach ($remove as $r) {
            Media::delete($r);
        }
        $gallery = array_values(array_diff($gallery, $remove));
        $gallery = array_merge($gallery, Media::storeMany($this->galleryFiles, 'services'));
        $this->gallery_images_json = self::encodeJson($gallery);

        return $this->save(false);
    }

    public static function active()
    {
        return static::find()->where(['is_active' => 1])->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC]);
    }

    /** @return array<string,string> title => title (for dropdowns) */
    public static function titleList(): array
    {
        $titles = static::active()->select('title')->column();
        $list = array_combine($titles, $titles) ?: [];
        // Ensure all 7 NJ Interiors core disciplines are always selectable
        foreach (self::coreDefinitions() as $def) {
            $t = $def['title'];
            if (!isset($list[$t])) {
                $list[$t] = $t;
            }
        }
        return $list;
    }

    /**
     * Canonical 7 NJ Interiors expertise definitions used as defaults and pre-migration fallbacks.
     */
    public static function coreDefinitions(): array
    {
        return [
            [
                'slug' => 'residential-interior-design',
                'legacy_slugs' => ['residential-interiors'],
                'title' => 'Residential Interior Design',
                'short_description' => 'Bespoke luxury residences, villas and apartments crafted for timeless comfort and quiet architectural poise.',
                'featured_image' => 'uploads/seed/royal_noir_living.jpg',
                'starting_price' => 450000,
                'deliverables' => ['Spatial planning & ergonomic furniture layouts', '3D architectural visualisations', 'Curated material, stone & timber palettes'],
            ],
            [
                'slug' => 'commercial-interior-design',
                'legacy_slugs' => ['commercial-interiors'],
                'title' => 'Commercial Interior Design',
                'short_description' => 'Executive offices, studios, hospitality lounges and retail environments engineered for brand distinction.',
                'featured_image' => 'uploads/seed/commercial_lobby.jpg',
                'starting_price' => 800000,
                'deliverables' => ['Brand-aligned architectural concept', 'Executive cabins, boardrooms & lounges', 'Acoustic, lighting & MEP coordination'],
            ],
            [
                'slug' => 'modular-kitchens',
                'legacy_slugs' => [],
                'title' => 'Modular Kitchens',
                'short_description' => 'Precision-engineered modular kitchens pairing ergonomic workflow with enduring materials and hardware.',
                'featured_image' => 'uploads/seed/minimal_kitchen.jpg',
                'starting_price' => 185000,
                'deliverables' => ['Ergonomic L, U, parallel or island layouts', 'BWP marine-grade plywood carcasses', 'Soft-close Blum / Hettich hardware systems'],
            ],
            [
                'slug' => 'custom-furniture',
                'legacy_slugs' => [],
                'title' => 'Custom Furniture',
                'short_description' => 'Bespoke sofas, beds, dining tables and architectural consoles crafted to exact proportions and finishes.',
                'featured_image' => 'uploads/seed/custom_furniture.jpg',
                'starting_price' => 35000,
                'deliverables' => ['Bespoke shop drawings & proportion studies', 'Seasoned hardwood, veneer & metal joinery', 'Tailored fabric and leather upholstery'],
            ],
            [
                'slug' => 'space-planning',
                'legacy_slugs' => [],
                'title' => 'Space Planning',
                'short_description' => 'Intelligent spatial zoning, circulation clarity and furniture layouts that unlock every square foot.',
                'featured_image' => 'uploads/seed/space_planning.jpg',
                'starting_price' => 15000,
                'deliverables' => ['On-site dimensional survey & as-built plans', 'Zoning & circulation optimisation', 'Furniture placement & clearance drawings'],
            ],
            [
                'slug' => 'architectural-metalwork',
                'legacy_slugs' => [],
                'title' => 'Architectural Metalwork',
                'short_description' => 'Custom steel partitions, brass-toned screens, staircase balustrades and precision metal detailing.',
                'featured_image' => 'uploads/site/svc-cnc-jali.jpg',
                'starting_price' => 45000,
                'deliverables' => ['Slimline steel & glass partitions', 'CNC-cut decorative screens & jali', 'Bespoke metal furniture frames & bases'],
            ],
            [
                'slug' => 'turnkey-interior-solutions',
                'legacy_slugs' => [],
                'title' => 'Turnkey Interior Solutions',
                'short_description' => 'Single-point design-to-handover execution covering civil work, MEP, carpentry, metalwork and styling.',
                'featured_image' => 'uploads/hero/20261101_9ddce80ba815f2e3a131.png',
                'starting_price' => 600000,
                'deliverables' => ['Dedicated creative & engineering supervision', 'Transparent itemised BOQ & milestone schedule', 'Civil, electrical, plumbing & HVAC execution'],
            ],
        ];
    }

    /**
     * Returns the 7 NJ Interiors expertise cards, backed by DB rows when available.
     * @return self[]
     */
    public static function njExpertiseList(): array
    {
        $dbRows = static::active()->all();
        $bySlug = [];
        foreach ($dbRows as $row) {
            $bySlug[$row->slug] = $row;
        }

        $result = [];
        $usedIds = [];
        foreach (self::coreDefinitions() as $def) {
            $matched = $bySlug[$def['slug']] ?? null;
            if (!$matched) {
                foreach ($def['legacy_slugs'] as $ls) {
                    if (isset($bySlug[$ls])) {
                        $matched = $bySlug[$ls];
                        $matched->title = $def['title'];
                        $matched->short_description = $def['short_description'];
                        break;
                    }
                }
            }
            if ($matched) {
                $usedIds[$matched->id] = true;
                $result[] = $matched;
            } else {
                $placeholder = new static([
                    'title' => $def['title'],
                    'slug' => $def['slug'],
                    'short_description' => $def['short_description'],
                    'featured_image' => $def['featured_image'],
                    'starting_price' => $def['starting_price'],
                    'deliverables_json' => self::encodeJson($def['deliverables']),
                    'is_active' => 1,
                ]);
                $result[] = $placeholder;
            }
        }

        foreach ($dbRows as $row) {
            if (!isset($usedIds[$row->id]) && $row->slug !== 'bedroom-designs') {
                $result[] = $row;
            }
        }

        return $result;
    }
}
