<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

abstract class BaseController extends Controller
{
    /**
     * @param  array<string, mixed>  $props
     */
    protected function render(string $component, array $props = []): Response
    {
        return Inertia::render($component, $props);
    }

    protected function back(?string $message = null): RedirectResponse
    {
        $redirect = back();

        return $message === null ? $redirect : $redirect->with('success', $message);
    }

    /**
     * @param  array<string, mixed>  $parameters
     */
    protected function redirectToRoute(string $route, array $parameters = [], ?string $message = null): RedirectResponse
    {
        $redirect = redirect()->route($route, $parameters);

        return $message === null ? $redirect : $redirect->with('success', $message);
    }
}
