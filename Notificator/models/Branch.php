<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Branch extends ActiveRecord
{
    public static function getDb()
    {
        return \Yii::$app->db; 
    }

    public static function tableName()
    {
        return 'branches';
    }

    public static function findById($id)
    {
        return static::findOne($id);
    }
}