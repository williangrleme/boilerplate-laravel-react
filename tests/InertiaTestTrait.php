<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia;

/**
 * Reusable assertions over Laravel's native test asserts (response, Inertia, database).
 */
trait InertiaTestTrait
{
    /**
     * @param  list<string>  $props
     */
    public function assertInertiaComponent(TestResponse $response, string $component, array $props = []): void
    {
        $response->assertOk();

        $response->assertInertia(function (AssertableInertia $page) use ($component, $props): void {
            $page->component($component);

            foreach ($props as $prop) {
                $page->has($prop);
            }
        });
    }

    public function assertInertiaList(TestResponse $response, string $component, string $key = 'items'): void
    {
        $response->assertOk();

        $response->assertInertia(
            fn (AssertableInertia $page) => $page->component($component)->has("{$key}.data")
        );
    }

    public function assertSuccessRedirect(TestResponse $response, string $route): void
    {
        $response->assertRedirect($route);
    }

    public function assertValidationErrors(TestResponse $response, string $field): void
    {
        if ($response->status() === 422) {
            $response->assertJsonValidationErrors([$field]);

            return;
        }

        $response->assertSessionHasErrors([$field]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function assertModelWasCreated(string $table, array $data): void
    {
        $this->assertDatabaseHas($table, $data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function assertModelWasUpdated(string $table, array $data): void
    {
        $this->assertDatabaseHas($table, $data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function assertModelWasDeleted(string $table, array $data): void
    {
        $this->assertSoftDeleted($table, $data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function assertDatabaseMissingModel(string $table, array $data): void
    {
        $this->assertDatabaseMissing($table, $data);
    }
}
