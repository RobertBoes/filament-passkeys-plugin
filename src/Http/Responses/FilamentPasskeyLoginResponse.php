<?php

declare(strict_types=1);

namespace RobertBoes\FilamentPasskeys\Http\Responses;

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Http\JsonResponse;
use Laravel\Passkeys\Contracts\PasskeyLoginResponse as PasskeyLoginResponseContract;

class FilamentPasskeyLoginResponse implements PasskeyLoginResponseContract
{
    /**
     * The passkey login route is not a panel route, so Filament has no current
     * panel here. The login button stores its panel under this session key.
     */
    public const PANEL_SESSION_KEY = 'filament-passkeys.login_panel';

    public function toResponse($request): JsonResponse
    {
        $panel = $this->resolvePanel();

        // Panel::getUrl() resolves tenants through the current panel.
        Filament::setCurrentPanel($panel);

        $url = $panel?->getUrl() ?? config('app.url');

        return new JsonResponse([
            'redirect' => redirect()->intended($url)->getTargetUrl(),
        ]);
    }

    protected function resolvePanel(): ?Panel
    {
        $panelId = session()->pull(self::PANEL_SESSION_KEY);

        return (is_string($panelId) ? Filament::getPanel($panelId) : null)
            ?? Filament::getCurrentOrDefaultPanel();
    }
}
