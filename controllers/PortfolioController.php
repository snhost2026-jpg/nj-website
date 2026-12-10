<?php

namespace app\controllers;

use app\models\CmsPage;
use app\models\Project;
use app\models\SiteSettings;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class PortfolioController extends Controller
{
    /**
     * Projects Showcase Directory (/projects)
     */
    public function actionIndex()
    {
        $page = CmsPage::findBySlug('portfolio');
        $settings = SiteSettings::get();
        $projects = Project::active()->all();

        $categories = [];
        foreach ($projects as $proj) {
            if ($proj->category && !in_array($proj->category, $categories, true)) {
                $categories[] = $proj->category;
            }
        }

        return $this->render('index', [
            'page' => $page,
            'settings' => $settings,
            'categories' => $categories,
            'projects' => $projects,
        ]);
    }

    /**
     * Individual Project Case Study Page (/projects/<slug>)
     */
    public function actionView(string $slug)
    {
        $project = Project::findOne(['slug' => $slug, 'is_active' => 1]);
        if (!$project) {
            throw new NotFoundHttpException('The requested project could not be found.');
        }

        $settings = SiteSettings::get();
        $moreProjects = Project::find()
            ->where(['is_active' => 1])
            ->andWhere(['!=', 'id', $project->id])
            ->andFilterWhere(['category' => $project->category])
            ->limit(3)
            ->all();

        return $this->render('view', [
            'project' => $project,
            'settings' => $settings,
            'moreProjects' => $moreProjects,
        ]);
    }
}
