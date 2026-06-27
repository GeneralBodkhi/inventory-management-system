<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class DashboardUser extends ActiveRecord implements IdentityInterface
{
    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName()
    {
        return 'users';
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        if (strpos($token, '|') === false) {
            return null;
        }
        [$id, $plainTextToken] = explode('|', $token, 2);
        
        $db = \Yii::$app->db; 
        $tokenRow = $db->createCommand(
            'SELECT tokenable_id FROM personal_access_tokens WHERE id = :id',
            [':id' => $id]
        )->queryOne();

        if (!$tokenRow) {
            return null;
        }

        return static::findOne($tokenRow['tokenable_id']);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey() { return null; }
    public function validateAuthKey($authKey) { return false; }
}