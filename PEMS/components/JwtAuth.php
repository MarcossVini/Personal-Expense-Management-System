<?php

namespace app\components;

use Yii;
use yii\filters\auth\AuthMethod;
use yii\web\UnauthorizedHttpException;

class JwtAuth extends AuthMethod
{
    public function authenticate($user, $request, $response)
    {
        $header = $request->headers->get('Authorization');

        if (!$header) {
            throw new UnauthorizedHttpException('Token não informado');
        }

        if (!preg_match('/Bearer\s+(.*)$/i', $header, $matches)) {
            throw new UnauthorizedHttpException('Formato inválido');
        }

        $token = $matches[1];

        try {

            $payload = Yii::$app->jwt->validateToken($token);

            $identity = \app\models\User::findOne($payload->sub);

            if (!$identity) {
                throw new UnauthorizedHttpException(
                    'Usuário não encontrado'
                );
            }

            Yii::$app->user->setIdentity($identity);

            return $identity;

        } catch (\Exception $e) {

            throw new UnauthorizedHttpException(
                'Token inválido'
            );
        }
    }
}