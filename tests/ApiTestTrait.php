<?php

declare(strict_types=1);

namespace Tests;

use App\Models\User;
use Illuminate\Testing\TestResponse;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;

trait ApiTestTrait
{
    protected function tokenFor(User $user): string
    {
        /** @var JWTGuard $guard */
        $guard = auth('api');

        return $guard->login($user);
    }

    protected function assertApiSuccess(TestResponse $response, int $status = 200): TestResponse
    {
        $response->assertStatus($status);
        $response->assertJsonPath('success', true);

        return $response;
    }

    protected function assertApiError(TestResponse $response, int $status): TestResponse
    {
        $response->assertStatus($status);
        $response->assertJsonPath('success', false);

        return $response;
    }
}
