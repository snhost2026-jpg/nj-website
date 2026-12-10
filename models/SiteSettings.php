<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Global CMS configuration (single row).
 *
 * @property int $id
 * @property string $company_name
 * @property string|null $tagline
 * @property string|null $owner_name
 * @property string|null $phone_primary
 * @property string|null $phone_secondary
 * @property string|null $whatsapp_number
 * @property string|null $email
 * @property string|null $address
 * @property string|null $working_hours
 * @property string|null $map_embed_url
 * @property string|null $facebook_url
 * @property string|null $instagram_url
 * @property string|null $footer_text
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property int $rate_essential
 * @property int $rate_luxury_gold
 * @property int $rate_bespoke_signature
 */
class SiteSettings extends ActiveRecord
{
    private static ?self $_instance = null;

    public static function tableName(): string
    {
        return '{{%site_settings}}';
    }

    /**
     * Returns the single settings row (memoised per request),
     * centralised with config/params.php['brand'] defaults and sanitised
     * against any unmigrated legacy branding values.
     */
    public static function get(): self
    {
        if (self::$_instance === null) {
            $brand = Yii::$app->params['brand'] ?? [];
            $row = static::find()->orderBy(['id' => SORT_ASC])->one();
            if ($row === null) {
                $row = new static([
                    'company_name' => $brand['name'] ?? 'NJ Interiors',
                    'tagline' => $brand['primaryTagline'] ?? 'Crafting Luxury with Care.',
                    'owner_name' => $brand['creativeDirector'] ?? 'Nitesh Jangda',
                    'phone_primary' => $brand['phonePrimary'] ?? '',
                    'phone_secondary' => $brand['phoneSecondary'] ?? '',
                    'whatsapp_number' => $brand['whatsappNumber'] ?? '',
                    'email' => $brand['email'] ?? '',
                    'address' => $brand['address'] ?? 'Bhubaneswar, Odisha, India',
                    'working_hours' => $brand['workingHours'] ?? 'Mon – Sat · 10:00 AM – 7:30 PM',
                    'map_embed_url' => $brand['mapEmbedUrl'] ?? '',
                    'footer_text' => 'Established in 2016 in Bhubaneswar, NJ Interiors blends four generations of craftsmanship with contemporary residential and commercial interior architecture.',
                    'meta_title' => 'NJ Interiors | Luxury Interior Designers in Bhubaneswar',
                    'meta_description' => 'Discover NJ Interiors, a Bhubaneswar-based interior design studio established in 2016, blending generations of craftsmanship with modern residential and commercial design.',
                    'rate_essential' => 1450,
                    'rate_luxury_gold' => 2400,
                    'rate_bespoke_signature' => 3800,
                ]);
            } else {
                self::sanitiseLegacyBrand($row, $brand);
            }
            self::$_instance = $row;
        }
        return self::$_instance;
    }

    /**
     * Ensures no legacy branding or contact details leak through before DB migration runs.
     */
    private static function sanitiseLegacyBrand(self $row, array $brand): void
    {
        $legacyPhones = ['919778646212', '9778646212', '919337080037', '9337080037'];
        $cleanDigits = static fn(?string $v): string => preg_replace('/\D+/', '', (string) $v);

        if (stripos((string) $row->company_name, 'iconic') !== false || trim((string) $row->company_name) === '') {
            $row->company_name = $brand['name'] ?? 'NJ Interiors';
        }
        if (stripos((string) $row->tagline, 'design • create') !== false || stripos((string) $row->tagline, 'iconic') !== false || trim((string) $row->tagline) === '') {
            $row->tagline = $brand['primaryTagline'] ?? 'Crafting Luxury with Care.';
        }
        if (stripos((string) $row->owner_name, 'santosh') !== false || trim((string) $row->owner_name) === '') {
            $row->owner_name = $brand['creativeDirector'] ?? 'Nitesh Jangda';
        }
        if (in_array($cleanDigits($row->phone_primary), $legacyPhones, true)) {
            $row->phone_primary = (string) ($brand['phonePrimary'] ?? '');
        }
        if (in_array($cleanDigits($row->phone_secondary), $legacyPhones, true)) {
            $row->phone_secondary = (string) ($brand['phoneSecondary'] ?? '');
        }
        if (in_array($cleanDigits($row->whatsapp_number), $legacyPhones, true)) {
            $row->whatsapp_number = (string) ($brand['whatsappNumber'] ?? '');
        }
        if (stripos((string) $row->email, 'iconic') !== false) {
            $row->email = (string) ($brand['email'] ?? '');
        }
        if (stripos((string) $row->footer_text, 'iconic') !== false || trim((string) $row->footer_text) === '') {
            $row->footer_text = 'Established in 2016 in Bhubaneswar, NJ Interiors blends four generations of craftsmanship with contemporary residential and commercial interior architecture.';
        }
        if (stripos((string) $row->meta_title, 'iconic') !== false || trim((string) $row->meta_title) === '') {
            $row->meta_title = 'NJ Interiors | Luxury Interior Designers in Bhubaneswar';
        }
        if (stripos((string) $row->meta_description, 'iconic') !== false || trim((string) $row->meta_description) === '') {
            $row->meta_description = 'Discover NJ Interiors, a Bhubaneswar-based interior design studio established in 2016, blending generations of craftsmanship with modern residential and commercial design.';
        }
    }

    public function rules(): array
    {
        return [
            [['company_name'], 'required'],
            [['company_name', 'owner_name'], 'string', 'max' => 120],
            [['tagline', 'meta_title', 'working_hours'], 'string', 'max' => 160],
            [['phone_primary', 'phone_secondary', 'whatsapp_number'], 'string', 'max' => 20],
            [['phone_primary', 'phone_secondary'], 'match', 'pattern' => '/^\+?[0-9 \-]{7,20}$/', 'skipOnEmpty' => true],
            ['whatsapp_number', 'match', 'pattern' => '/^[0-9]{10,15}$/', 'skipOnEmpty' => true, 'message' => 'Digits only incl. country code, e.g. 9198XXXXXXXX'],
            ['email', 'email', 'skipOnEmpty' => true],
            [['address', 'footer_text'], 'string', 'max' => 500],
            ['map_embed_url', 'url', 'skipOnEmpty' => true],
            ['map_embed_url', 'string', 'max' => 1000],
            [['facebook_url', 'instagram_url'], 'url', 'skipOnEmpty' => true],
            ['meta_description', 'string', 'max' => 320],
            [['rate_essential', 'rate_luxury_gold', 'rate_bespoke_signature'], 'required'],
            [['rate_essential', 'rate_luxury_gold', 'rate_bespoke_signature'], 'integer', 'min' => 100, 'max' => 100000],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'owner_name' => 'Creative Director',
            'rate_essential' => 'Essential (₹ / sq.ft.)',
            'rate_luxury_gold' => 'Luxury Gold (₹ / sq.ft.)',
            'rate_bespoke_signature' => 'Bespoke Signature (₹ / sq.ft.)',
            'whatsapp_number' => 'WhatsApp Number (digits with country code)',
            'map_embed_url' => 'Google Map Embed URL',
        ];
    }

    public function hasVerifiedPhone(): bool
    {
        return trim((string) $this->phone_primary) !== '';
    }

    public function hasVerifiedWhatsapp(): bool
    {
        return $this->getWhatsappDigits() !== '';
    }

    public function hasVerifiedEmail(): bool
    {
        return trim((string) $this->email) !== '';
    }

    /** Digits-only WhatsApp number (empty string when not yet configured). */
    public function getWhatsappDigits(): string
    {
        $raw = trim((string) ($this->whatsapp_number ?: $this->phone_primary));
        if ($raw === '') {
            return '';
        }
        $n = preg_replace('/\D+/', '', $raw);
        return strlen($n) === 10 ? '91' . $n : $n;
    }

    public function whatsappUrl(string $text = ''): string
    {
        $digits = $this->getWhatsappDigits();
        if ($digits === '') {
            return '';
        }
        return 'https://wa.me/' . $digits . ($text !== '' ? '?text=' . rawurlencode($text) : '');
    }

    public static function telHref(?string $phone): string
    {
        return 'tel:' . preg_replace('/[^0-9+]/', '', (string) $phone);
    }

    /** Estimator rates keyed by tier name. */
    public function getEstimatorRates(): array
    {
        return [
            'Essential' => (int) $this->rate_essential,
            'Luxury Gold' => (int) $this->rate_luxury_gold,
            'Bespoke Signature' => (int) $this->rate_bespoke_signature,
        ];
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        self::$_instance = null;
        Yii::$app->cache?->delete('site_settings');
    }
}
