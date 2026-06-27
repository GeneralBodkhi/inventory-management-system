<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Post extends ActiveRecord
{
    public static function getDb() { return Yii::$app->db_dashboard; }
    
    public static function tableName() { return '{{%posts}}'; }

    public static function findAccessible($user) 
    {
        if ($user->role === 'superadmin') {
            return self::find();
        }

        return self::find()->where(['or',
            ['visibility_type' => 'all'],
            ['and', ['visibility_type' => 'branch'], ['branch_id' => $user->branch_id]],
            ['and', ['visibility_type' => 'admin'], ['target_admin_id' => $user->id]]
        ]);
    }

    public function rules()
    {
        return [
            [['title', 'content', 'visibility_type'], 'required'],
            [['title'], 'string', 'max' => 255],
            [['content'], 'string'],
            [['visibility_type'], 'in', 'range' => ['all', 'branch', 'admin']],
            [['branch_id', 'target_admin_id'], 'integer'],
        ];
    }
}