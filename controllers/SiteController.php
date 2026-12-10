<?php

namespace app\controllers;

use Yii;
use app\models\CmsPage;
use app\models\HeroStyle;
use app\models\Project;
use app\models\Service;
use app\models\SiteSettings;
use app\models\Testimonial;
use app\models\UserQuery;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends Controller
{
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
                'layout' => 'main',
            ],
        ];
    }

    /**
     * Home Page (/)
     */
    public function actionIndex()
    {
        $page = CmsPage::findBySlug('home');
        $settings = SiteSettings::get();
        $heroPresets = HeroStyle::activeOrdered()->all();
        $heroPresetsJson = array_map(static fn($p) => $p->toClientArray(), $heroPresets);
        $services = Service::njExpertiseList();
        $projects = Project::find()
            ->where(['is_active' => 1])
            ->orderBy(['is_featured' => SORT_DESC, 'id' => SORT_ASC])
            ->limit(6)
            ->all();
        $testimonials = Testimonial::find()->where(['is_active' => 1])->all();

        return $this->render('index', [
            'page' => $page,
            'settings' => $settings,
            'heroPresets' => $heroPresets,
            'heroPresetsJson' => $heroPresetsJson,
            'services' => $services,
            'projects' => $projects,
            'testimonials' => $testimonials,
        ]);
    }

    /**
     * About Us Page (/about)
     */
    public function actionAbout()
    {
        $page = CmsPage::findBySlug('about');
        $settings = SiteSettings::get();
        $extra = $page ? $page->getExtra() : [];

        return $this->render('about', [
            'page' => $page,
            'settings' => $settings,
            'extra' => $extra,
        ]);
    }

    /**
     * Curated Architectural Gallery Page (/gallery)
     */
    public function actionGallery()
    {
        $settings = SiteSettings::get();
        $projects = Project::active()->all();

        $galleryItems = [
            ['src' => 'uploads/hero/20261101_9ddce80ba815f2e3a131.png', 'title' => 'Daylight Living & Timber Flooring', 'category' => 'Residential', 'alt' => 'Contemporary residential living room interior with warm oak flooring by NJ Interiors'],
            ['src' => 'uploads/seed/royal_noir_living.jpg', 'title' => 'Sculptural Fluted Wall & Ambient Cove Lighting', 'category' => 'Residential', 'alt' => 'Luxury residential lounge with fluted panelling and warm cove lighting'],
            ['src' => 'uploads/seed/emerald_deco_lounge.jpg', 'title' => 'Bespoke Lounge Salon & Brass Accents', 'category' => 'Residential', 'alt' => 'Architectural living lounge with lacquered wall panels and brass detailing'],
            ['src' => 'uploads/seed/biophilic_zen_living.jpg', 'title' => 'Courtyard Natural Light Residence', 'category' => 'Residential', 'alt' => 'Serene courtyard living room with limestone flooring and teak ceiling'],
            ['src' => 'uploads/seed/minimal_kitchen.jpg', 'title' => 'Monolithic Quartz Island Kitchen', 'category' => 'Modular Kitchens', 'alt' => 'Modular kitchen designer showcase in Bhubaneswar with waterfall island'],
            ['src' => 'uploads/seed/royal_noir_kitchen.jpg', 'title' => 'Matte Charcoal Culinary Suite', 'category' => 'Modular Kitchens', 'alt' => 'Contemporary matte modular kitchen with under-cabinet lighting'],
            ['src' => 'uploads/seed/modern_minimal_bedroom.jpg', 'title' => 'Travertine & Linen Master Suite', 'category' => 'Residential', 'alt' => 'Quiet luxury master bedroom interior with travertine wall and linen upholstery'],
            ['src' => 'uploads/seed/neoclassical_bedroom.jpg', 'title' => 'Boiserie Panelled Bedroom Sanctuary', 'category' => 'Residential', 'alt' => 'Architectural bedroom interior with classic wall panelling'],
            ['src' => 'uploads/seed/commercial_lobby.jpg', 'title' => 'Backlit Stone Reception & Lounge', 'category' => 'Commercial', 'alt' => 'Commercial interior design reception with backlit onyx and linear lighting'],
            ['src' => 'uploads/seed/industrial_office.jpg', 'title' => 'Steel-Framed Glazing & Executive Desk', 'category' => 'Commercial', 'alt' => 'Commercial executive office with black steel partitions and walnut joinery'],
            ['src' => 'uploads/seed/custom_furniture.jpg', 'title' => 'Fluted Timber Credenza & Brass Frame', 'category' => 'Custom Furniture', 'alt' => 'Custom furniture craftsmanship combining fluted timber and architectural brass'],
            ['src' => 'uploads/site/svc-cnc-jali.jpg', 'title' => 'Precision Metalwork & Architectural Screens', 'category' => 'Architectural Metalwork', 'alt' => 'Custom architectural metalwork screen crafted with precision'],
        ];

        return $this->render('gallery', [
            'settings' => $settings,
            'projects' => $projects,
            'galleryItems' => $galleryItems,
        ]);
    }

    /**
     * Contact & Consultation Page (/contact)
     */
    public function actionContact()
    {
        $page = CmsPage::findBySlug('contact');
        $settings = SiteSettings::get();
        $model = new UserQuery(['scenario' => UserQuery::SCENARIO_CONTACT]);
        $model->query_source = UserQuery::SOURCE_CONTACT;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash(
                'success',
                "Thank you, {$model->full_name}. Your consultation request has been received by NJ Interiors. Nitesh Jangda and our studio team will connect with you shortly."
            );
            return $this->refresh();
        }

        return $this->render('contact', [
            'page' => $page,
            'settings' => $settings,
            'model' => $model,
        ]);
    }

    /**
     * Dynamic XML Sitemap (/sitemap.xml)
     */
    public function actionSitemap(): Response
    {
        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->set('Content-Type', 'application/xml; charset=UTF-8');

        $urls = [
            ['loc' => Url::to(['/site/index'], true), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => Url::to(['/site/about'], true), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => Url::to(['/service/index'], true), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => Url::to(['/portfolio/index'], true), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => Url::to(['/site/gallery'], true), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => Url::to(['/estimator/index'], true), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => Url::to(['/site/contact'], true), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        foreach (Service::njExpertiseList() as $svc) {
            if ($svc->slug) {
                $urls[] = [
                    'loc' => Url::to(['/service/view', 'slug' => $svc->slug], true),
                    'priority' => '0.8',
                    'changefreq' => 'monthly',
                ];
            }
        }

        foreach (Project::active()->all() as $proj) {
            $urls[] = [
                'loc' => Url::to(['/portfolio/view', 'slug' => $proj->slug], true),
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];
        }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        Yii::$app->response->content = $xml;
        return Yii::$app->response;
    }
}
