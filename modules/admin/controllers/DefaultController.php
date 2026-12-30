<?php

namespace app\modules\admin\controllers;

use Yii;
use app\models\ChangePasswordForm;
use app\models\HeroStyle;
use app\models\LoginForm;
use app\models\Project;
use app\models\Service;
use app\models\UserQuery;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

class DefaultController extends Controller
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Executive Dashboard (/admin)
     */
    public function actionIndex()
    {
        $totalQueries = (int) UserQuery::find()->count();
        $convertedQueries = (int) UserQuery::find()->where(['status' => 'Converted'])->count();
        $conversionRate = $totalQueries > 0 ? round(($convertedQueries / $totalQueries) * 100, 1) : 0;

        $kpis = [
            'total_queries' => $totalQueries,
            'unread_queries' => (int) UserQuery::find()->where(['is_read' => 0])->count(),
            'converted_queries' => $convertedQueries,
            'conversion_rate' => $conversionRate,
            'active_services' => (int) Service::find()->where(['is_active' => 1])->count(),
            'portfolio_projects' => (int) Project::find()->where(['is_active' => 1])->count(),
            'hero_styles' => (int) HeroStyle::find()->where(['is_active' => 1])->count(),
        ];

        // Status pipeline counts
        $statusCounts = [];
        foreach (UserQuery::STATUSES as $st) {
            $statusCounts[$st] = (int) UserQuery::find()->where(['status' => $st])->count();
        }

        // Recent 10 queries
        $recentQueries = UserQuery::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(10)
            ->all();

        // Recent portfolio projects
        $recentProjects = Project::find()
            ->orderBy(['id' => SORT_DESC])
            ->limit(4)
            ->all();

        return $this->render('index', [
            'kpis' => $kpis,
            'statusCounts' => $statusCounts,
            'recentQueries' => $recentQueries,
            'recentProjects' => $recentProjects,
        ]);
    }

    /**
     * Admin Login (/admin/login)
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['index']);
        }

        $this->layout = false; // Isolated luxury login screen
        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack(['/admin/default/index']);
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Change Admin Password (/admin/change-password)
     */
    public function actionChangePassword()
    {
        /** @var User $user */
        $user = Yii::$app->user->identity;
        $model = new ChangePasswordForm($user);

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->changePassword()) {
            Yii::$app->session->setFlash('success', 'Your admin password has been updated successfully.');
            return $this->refresh();
        }

        return $this->render('change-password', [
            'model' => $model,
        ]);
    }

    /**
     * Admin Logout (/admin/logout)
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();
        return $this->redirect(['/admin/default/login']);
    }
}
