<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Expense extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%expense}}';
    }
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }
    public function rules(): array
    {
        return [
            [['description', 'category', 'amount', 'expense_date'], 'required'],

            ['user_id', 'integer'],
            ['description', 'string', 'max' => 255],

            [
                'category',
                'in',
                'range' => [
                    'alimentacao',
                    'transporte',
                    'lazer',
                ],
            ],

            ['amount', 'number', 'min' => 0.01],

            ['expense_date', 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
