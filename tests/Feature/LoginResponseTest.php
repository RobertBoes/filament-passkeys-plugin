<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Panel;
use Filament\PanelRegistry;
use Illuminate\Http\Request;
use Laravel\Passkeys\Contracts\PasskeyLoginResponse;
use RobertBoes\FilamentPasskeys\FilamentPasskeysPlugin;

beforeEach(function () {
    // A second panel next to the default one from TestPanelProvider.
    app(PanelRegistry::class)->register(Panel::make()->id('other')->path('other'));
});

function loginRedirect(): string
{
    return app(PasskeyLoginResponse::class)
        ->toResponse(Request::create('/passkeys/login', 'POST'))
        ->getData(true)['redirect'];
}

it('redirects to the default panel', function () {
    expect(loginRedirect())->toBe(url('/test'));
});

it('redirects to the page the user was sent to log in from', function () {
    session()->put('url.intended', url('/test/orders/1'));

    expect(loginRedirect())->toBe(url('/test/orders/1'))
        ->and(session()->has('url.intended'))->toBeFalse();
});

it('redirects to the panel whose login page rendered the button', function () {
    // The passkey login route is not a panel route, so by the time the
    // response is built there is no current panel.
    Filament::setCurrentPanel('other');
    FilamentPasskeysPlugin::make()->renderLoginButton();
    Filament::setCurrentPanel(null);

    expect(loginRedirect())->toBe(url('/other'));
});

it('falls back to the default panel when the remembered panel is gone', function () {
    session()->put('filament-passkeys.login_panel', 'removed');

    expect(loginRedirect())->toBe(url('/test'));
});
