<?php

namespace app\controllers;

use yii\rest\Controller;
use app\models\DashboardUser;
use yii\filters\Cors;

class UserController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['corsFilter'] = ['class' => Cors::class];
        return $behaviors;
    }

    public function actionIndex()
    {
        return DashboardUser::find()->select(['id', 'name'])->asArray()->all();
    }
}