<?php

declare(strict_types=1);

use Filament\Panel;
use Filament\Schemas\Components\Section;
use Filament\View\PanelsRenderHook;
use RobertBoes\FilamentPasskeys\FilamentPasskeysPlugin;

it('keeps the options of each panel separate', function () {
    $admin = Panel::make()->id('admin')->plugin(
        FilamentPasskeysPlugin::make()
            ->withoutLoginButton()
            ->loginButtonLabel('Admin passkey'),
    );
    $app = Panel::make()->id('app')->plugin(FilamentPasskeysPlugin::make());

    $hooks = fn (Panel $panel): array => (fn (): array => $this->renderHooks)->call($panel);

    expect($hooks($admin))->toBeEmpty()
        ->and($hooks($app))->toHaveKey(PanelsRenderHook::AUTH_LOGIN_FORM_AFTER)
        ->and($app->getPlugin('filament-passkeys')->getLoginButtonLabel())->toBe('Sign in with passkey');
});

it('exposes a stable plugin id', function () {
    expect(FilamentPasskeysPlugin::make()->getId())->toBe('filament-passkeys');
});

it('builds the passkeys section as a Filament schema Section', function () {
    $section = FilamentPasskeysPlugin::passkeysSection();

    expect($section)->toBeInstanceOf(Section::class)
        ->and($section->isCompact())->toBeTrue();
});

it('toggles surfaces via with*/without* methods', function () {
    $plugin = FilamentPasskeysPlugin::make()
        ->withManagePage()
        ->withoutLoginButton()
        ->withoutProfilePageSection();

    expect($plugin)->toBeInstanceOf(FilamentPasskeysPlugin::class);
});

it('registers the install command', function () {
    $this->artisan('filament-passkeys:install', ['--no-migrate' => true])
        ->expectsConfirmation('Publish the filament-passkeys config too?', 'no')
        ->assertSuccessful();
});
