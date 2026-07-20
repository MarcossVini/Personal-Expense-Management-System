<?php

declare(strict_types=1);

namespace app\services;

use app\models\Expense;
use Yii;
use yii\data\Pagination;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;

class ExpenseService
{
    public function list(int $userId, array $filters, int $page = 1, int $pageSize = 10): array
    {
        $query = Expense::find()->where(['user_id' => $userId]);

        if (!empty($filters['category'])) {
            $query->andWhere(['category' => $filters['category']]);
        }

        if (!empty($filters['month']) && !empty($filters['year'])) {
            $startDate = sprintf('%s-%02d-01', $filters['year'], $filters['month']);
            $endDate = date('Y-m-t', strtotime($startDate));
            $query->andWhere(['between', 'expense_date', $startDate, $endDate]);
        }

        $query->orderBy(['expense_date' => SORT_DESC]);

        $count = (int) $query->count();
        $pagination = new Pagination([
            'totalCount' => $count,
            'defaultPageSize' => $pageSize,
            'page' => $page - 1,
        ]);

        $expenses = $query
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return [
            'total' => $count,
            'page' => $pagination->page + 1,
            'pageSize' => $pagination->pageSize,
            'data' => $expenses,
        ];
    }

    public function create(int $userId, array $data): Expense
    {
        $model = new Expense();
        $model->load($data, '');
        $model->user_id = $userId;

        if (!$model->save()) {
            throw new BadRequestHttpException(json_encode($model->errors));
        }

        return $model;
    }

    public function find(int $id, int $userId): Expense
    {
        $expense = Expense::findOne(['id' => $id, 'user_id' => $userId]);

        if (!$expense) {
            throw new NotFoundHttpException('Expense not found');
        }

        return $expense;
    }

    public function update(int $id, int $userId, array $data): Expense
    {
        $expense = $this->find($id, $userId);
        $expense->load($data, '');

        if (!$expense->save()) {
            throw new BadRequestHttpException(json_encode($expense->errors));
        }

        return $expense;
    }

    public function delete(int $id, int $userId): void
    {
        $expense = $this->find($id, $userId);

        if (!$expense->delete()) {
            throw new BadRequestHttpException('Unable to delete expense');
        }
    }
}
