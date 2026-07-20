<?php

namespace app\components;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtComponent
{
    private string $secretKey;

    public function __construct()
    {
        $this->secretKey = \Yii::$app->params['jwtSecret'];
    }

    private string $algorithm = 'HS256';

    public function generateToken(int $userId): string
    {
        $payload = [
            'iss' => 'PEMS',
            'aud' => 'PEMS',
            'iat' => time(),
            'exp' => time() + 86400, // 24 horas
            'sub' => $userId,
        ];

        return JWT::encode($payload, $this->secretKey, $this->algorithm);
    }

    public function validateToken(string $token): object
    {
        return JWT::decode(
            $token,
            new Key($this->secretKey, $this->algorithm)
        );
    }


}