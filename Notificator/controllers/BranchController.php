<?php

namespace app\controllers;

use yii\rest\Controller;
use app\models\Branch;
use yii\filters\Cors;

class BranchController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['corsFilter'] = ['class' => Cors::class];
        return $behaviors;
    }

    public function actionIndex()
    {
        return Branch::find()->select(['id', 'city', 'address'])->asArray()->all();
    }
}