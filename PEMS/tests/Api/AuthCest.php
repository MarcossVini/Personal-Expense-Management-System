<?php

declare(strict_types=1);

namespace app\tests\Api;

use app\tests\Support\ApiTester;

class AuthCest
{
    public function registerUser(ApiTester $I): void
    {
        $I->sendPost('/auth/register', [
            'email' => 'test@example.com',
            'password' => 'secret123',
        ]);
        $I->seeResponseCodeIs(200);
        $I->seeResponseContainsJson(['message' => 'User created successfully']);
    }

    public function loginUser(ApiTester $I): void
    {
        $I->sendPost('/auth/register', [
            'email' => 'login@example.com',
            'password' => 'secret123',
        ]);

        $I->sendPost('/auth/login', [
            'email' => 'login@example.com',
            'password' => 'secret123',
        ]);
        $I->seeResponseCodeIs(200);
        $I->seeResponseContainsJson(['token']);
    }

    public function loginWithInvalidCredentials(ApiTester $I): void
    {
        $I->sendPost('/auth/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'wrong',
        ]);
        $I->seeResponseCodeIs(200);
        $I->seeResponseContainsJson(['message' => 'Invalid credentials']);
    }
}
