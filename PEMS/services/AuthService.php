<?php

namespace app\services;

use app\models\User;
use Yii;
use yii\web\BadRequestHttpException;
use yii\web\UnauthorizedHttpException;
use app\components\JwtComponent;

class AuthService
{
    public function register(array $data): User
    {
        $user = new User();

        $user->email = $data['email'] ?? null;
        $user->password_hash = Yii::$app->security->generatePasswordHash(
            $data['password']
        );
        $user->auth_key = Yii::$app->security->generateRandomString();

        $user->created_at = time();
        $user->updated_at = time();

        if (!$user->validate()) {
            throw new BadRequestHttpException(json_encode($user->errors));
        }

        if (!$user->save()) {
            throw new BadRequestHttpException('Erro ao cadastrar usuário.');
        }

        return $user;
    }

    public function login(string $email, string $password): array
    {
        $user = User::findOne(['email' => $email]);

        if (!$user) {
            throw new UnauthorizedHttpException('E-mail ou senha inválidos.');
        }

        if (!Yii::$app->security->validatePassword($password, $user->password_hash)) {
            throw new UnauthorizedHttpException('E-mail ou senha inválidos.');
        }

        $jwt = new JwtComponent();

        return [
            'token' => $jwt->generateToken($user->id),
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
            ],
        ];
    }
}