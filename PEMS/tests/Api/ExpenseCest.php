<?php

declare(strict_types=1);

namespace app\tests\Api;

use app\tests\Support\ApiTester;

class ExpenseCest
{
    private string $token;

    public function _before(ApiTester $I): void
    {
        $I->sendPost('/auth/register', [
            'email' => 'expense@example.com',
            'password' => 'secret123',
        ]);

        $I->sendPost('/auth/login', [
            'email' => 'expense@example.com',
            'password' => 'secret123',
        ]);

        $response = json_decode($I->grabResponse(), true);
        $this->token = $response['token'] ?? '';
    }

    public function createExpense(ApiTester $I): void
    {
        $I->amBearerAuthenticated($this->token);
        $I->sendPost('/expenses', [
            'description' => 'Almoço',
            'amount' => 35.50,
            'date' => '2026-07-20',
            'category' => 'Alimentação',
        ]);
        $I->seeResponseCodeIs(201);
        $I->seeResponseContainsJson(['description' => 'Almoço']);
    }

    public function listExpenses(ApiTester $I): void
    {
        $I->amBearerAuthenticated($this->token);
        $I->sendGet('/expenses');
        $I->seeResponseCodeIs(200);
    }

    public function unauthorizedAccess(ApiTester $I): void
    {
        $I->sendGet('/expenses');
        $I->seeResponseCodeIs(401);
    }
}
