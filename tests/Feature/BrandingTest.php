<?php

declare(strict_types=1);

use App\Models\MenuItem;
use App\Services\SettingsService;
use Database\Seeders\DatabaseSeeder;

it('seeds the Oyaya Bot name and no links to another website', function () {
    $this->seed(DatabaseSeeder::class);
    $settings = app(SettingsService::class);

    expect(((array) $settings->get('welcome.message'))['en'])->toContain('Welcome to Oyaya Bot')
        ->and($settings->get('rewards.redemption_brand'))->toBe('Oyaya Bot')
        ->and($settings->get('webapp.url'))->toBeNull()
        ->and($settings->get('rewards.sport_url'))->toBeNull()
        ->and($settings->get('rewards.casino_url'))->toBeNull()
        ->and(MenuItem::query()->whereNotNull('url')->count())->toBe(0);
});

it('shows the Oyaya Bot name on the public page and the sign-in page', function () {
    $this->get('/')->assertOk()->assertSee('Oyaya Bot');
    $this->get('/admin/login')->assertOk()->assertSee('Oyaya Bot');
});
