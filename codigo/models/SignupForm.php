<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;
use yii\db\Connection;

class SignupForm extends Model
{
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $passwordRepeat = '';

    public function rules(): array
    {
        return [
            [['username', 'email', 'password', 'passwordRepeat'], 'required'],
            [['username', 'email'], 'trim'],
            ['username', 'string', 'min' => 3, 'max' => 50],
            ['username', 'unique', 'targetClass' => Usuario::class, 'targetAttribute' => 'Username', 'message' => 'Este nombre de usuario ya está en uso.'],
            ['email', 'email', 'message' => 'Introduce un correo electrónico válido.'],
            ['email', 'unique', 'targetClass' => Usuario::class, 'targetAttribute' => 'Email', 'message' => 'Este correo electrónico ya está registrado.'],
            ['password', 'string', 'min' => 6],
            ['passwordRepeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Las contraseñas no coinciden.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'username' => 'Usuario',
            'email' => 'Correo electrónico',
            'password' => 'Contraseña',
            'passwordRepeat' => 'Repetir contraseña',
        ];
    }

    public function signup(): ?Usuario
    {
        if (!$this->validate()) {
            return null;
        }

        return Yii::$app->db->transaction(function (Connection $db) {
            $usuario = new Usuario();
            $usuario->Username = $this->username;
            $usuario->Email = $this->email; // Si en tu tabla se llama 'email' en minúscula, cámbialo aquí y arriba
            $usuario->Password = Yii::$app->security->generatePasswordHash($this->password);
            $usuario->Activo = 1;

            if (!$usuario->save(false)) {
                return null;
            }

            $db->createCommand()->insert('Registrado', [
                'Usuario_ID' => $usuario->Usuario_ID,
            ])->execute();

            return $usuario;
        });
    }
}