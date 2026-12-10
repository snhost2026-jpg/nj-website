<?php

namespace app\controllers;

use Yii;
use app\models\UserQuery;
use yii\web\Controller;

class InquiryController extends Controller
{
    /**
     * Universal submission endpoint for consultation & inquiry forms.
     */
    public function actionSubmit()
    {
        $model = new UserQuery();
        $post = Yii::$app->request->post('UserQuery', []);

        $source = $post['query_source'] ?? UserQuery::SOURCE_CONTACT;
        if (!in_array($source, UserQuery::SOURCES, true)) {
            $source = UserQuery::SOURCE_CONTACT;
        }

        $scenarioMap = [
            UserQuery::SOURCE_CONTACT => UserQuery::SCENARIO_CONTACT,
            UserQuery::SOURCE_HERO => UserQuery::SCENARIO_HERO,
            UserQuery::SOURCE_SERVICE => UserQuery::SCENARIO_SERVICE,
            UserQuery::SOURCE_ESTIMATOR => UserQuery::SCENARIO_ESTIMATOR,
        ];
        $model->scenario = $scenarioMap[$source] ?? UserQuery::SCENARIO_DEFAULT;
        $model->query_source = $source;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash(
                'success',
                "Thank you, {$model->full_name}. Your consultation request has been received by NJ Interiors. Nitesh Jangda and our studio team will contact you shortly."
            );
        } else {
            $errors = $model->getFirstErrors();
            $msg = reset($errors) ?: 'Could not submit your enquiry. Please check the highlighted fields.';
            Yii::$app->session->setFlash('error', $msg);
        }

        return $this->goBack(Yii::$app->request->referrer ?: ['/site/index']);
    }
}
