<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\components\JwtAuth;
use app\models\Expense as ExpenseModel;
use app\services\ExpenseService;
use yii\rest\Controller;
use yii\web\Response;

class ExpenseController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ExpenseService $expenseService = new ExpenseService(),
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return [
            'authenticator' => [
                'class' => JwtAuth::class,
            ],
        ];
    }

    public function actionIndex(): array
    {
        $filters = [
            'category' => Yii::$app->request->get('category'),
            'month' => Yii::$app->request->get('month'),
            'year' => Yii::$app->request->get('year'),
        ];

        $page = (int) Yii::$app->request->get('page', 1);
        $pageSize = (int) Yii::$app->request->get('pageSize', 10);

        return $this->expenseService->list(
            (int) Yii::$app->user->id,
            $filters,
            $page,
            $pageSize,
        );
    }

    public function actionCreate(): mixed
    {
        try {
            $expense = $this->expenseService->create(
                (int) Yii::$app->user->id,
                Yii::$app->request->bodyParams,
            );

            Yii::$app->response->statusCode = 201;
            return $expense;
        } catch (\yii\web\BadRequestHttpException $e) {
            Yii::$app->response->statusCode = 422;
            return ['errors' => json_decode($e->getMessage(), true) ?: $e->getMessage()];
        }
    }

    public function actionView(int $id)
    {
        return $this->expenseService->find($id, (int) Yii::$app->user->id);
    }

    public function actionUpdate(int $id): array
    {
        try {
            $expense = $this->expenseService->update(
                $id,
                (int) Yii::$app->user->id,
                Yii::$app->request->bodyParams,
            );

            return ['message' => 'Expense updated successfully', 'expense' => $expense];
        } catch (\yii\web\BadRequestHttpException $e) {
            Yii::$app->response->statusCode = 422;
            return ['errors' => json_decode($e->getMessage(), true) ?: $e->getMessage()];
        }
    }

    public function actionDelete(int $id): array
    {
        $this->expenseService->delete($id, (int) Yii::$app->user->id);
        return ['message' => 'Expense deleted successfully'];
    }
}
