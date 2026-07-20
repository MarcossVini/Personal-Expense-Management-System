<?php

declare(strict_types=1);

namespace app\controllers;

use app\services\AuthService;
use Yii;
use yii\rest\Controller;
use yii\web\BadRequestHttpException;
use yii\web\UnauthorizedHttpException;

class AuthController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly AuthService $authService = new AuthService(),
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionRegister(): array
    {
        try {
            $user = $this->authService->register(Yii::$app->request->post());

            return [
                'message' => 'User created successfully',
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                ],
            ];
        } catch (BadRequestHttpException $e) {
            Yii::$app->response->statusCode = 422;
            return ['errors' => json_decode($e->getMessage(), true) ?: $e->getMessage()];
        }
    }

    public function actionLogin(): array
    {
        $data = Yii::$app->request->post();

        try {
            return $this->authService->login(
                $data['email'] ?? '',
                $data['password'] ?? '',
            );
        } catch (UnauthorizedHttpException $e) {
            Yii::$app->response->statusCode = 401;
            return ['message' => $e->getMessage()];
        }
    }
}
