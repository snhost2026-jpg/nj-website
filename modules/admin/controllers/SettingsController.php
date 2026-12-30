<?php

namespace app\modules\admin\controllers;

use Yii;
use app\models\ChangePasswordForm;
use app\models\SiteSettings;
use app\models\User;
use yii\web\Controller;

class SettingsController extends Controller
{
    /**
     * Edit global site settings, cost estimator rates, and admin password (/admin/settings)
     */
    public function actionIndex()
    {
        $model = SiteSettings::get();
        /** @var User $user */
        $user = Yii::$app->user->identity;
        $passwordModel = new ChangePasswordForm($user);

        if (Yii::$app->request->isPost) {
            if ($passwordModel->load(Yii::$app->request->post())) {
                if ($passwordModel->changePassword()) {
                    Yii::$app->session->setFlash('success', 'Admin password updated successfully.');
                    return $this->refresh();
                }
            } elseif ($model->load(Yii::$app->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Global site settings and estimator rates updated.');
                return $this->refresh();
            }
        }

        return $this->render('index', [
            'model' => $model,
            'passwordModel' => $passwordModel,
        ]);
    }
}
