<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class Usuario extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'Usuario';
    }

    public static function findIdentity($id)
    {
        return static::findOne(['Usuario_ID' => $id, 'Activo' => 1]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByUsername($username)
    {
        return static::findOne(['Username' => $username, 'Activo' => 1]);
    }

    public function getId()
    {
        return $this->Usuario_ID;
    }

    /**
     * Nombre de usuario tal y como se muestra en la interfaz: con la inicial en mayúscula.
     */
    public static function nombreVisible(?string $username): string
    {
        $username = trim((string) $username);
        if ($username === '') {
            return '';
        }

        return mb_strtoupper(mb_substr($username, 0, 1)) . mb_substr($username, 1);
    }

    public function getAuthKey()
    {
        return hash_hmac('sha256', $this->Usuario_ID . ':' . $this->Password,
            Yii::$app->request->cookieValidationKey);
    }

    public function validateAuthKey($authKey)
    {
        return is_string($authKey) && hash_equals($this->getAuthKey(), $authKey);
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->Password);
    }

    public function esRegistrado()
    {
        return (new \yii\db\Query())->from('Registrado')
            ->where(['Usuario_ID' => $this->getId()])->exists();
    }

    public function esSuperAdministrador(): bool
    {
        return (new \yii\db\Query())->from('Super_Administrador')
            ->where(['Usuario_ID' => $this->getId()])->exists();
    }

    public function esModerador(): bool
    {
        return (new \yii\db\Query())->from('Moderador')
            ->where(['Usuario_ID' => $this->getId()])->exists();
    }

    public function esNutricionista(): bool
    {
        return (new \yii\db\Query())->from('Nutricionista')
            ->where(['Usuario_ID' => $this->getId()])->exists();
    }

    public function puedeModerar(): bool
    {
        return $this->esModerador() || $this->esSuperAdministrador();
    }

    public function puedeGestionarCatalogo(): bool
    {
        return $this->esNutricionista() || $this->esSuperAdministrador();
    }

    public function puedeAccederA4(): bool
    {
        return $this->esRegistrado() || $this->esSuperAdministrador();
    }
}
