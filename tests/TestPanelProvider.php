<?php

declare(strict_types=1);

namespace RobertBoes\FilamentPasskeys\Tests;

use Filament\Http\Middleware\Authenticate;
use Filament\Panel;
use Filament\PanelProvider;
use RobertBoes\FilamentPasskeys\FilamentPasskeysPlugin;

class TestPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('test')
            ->path('test')
            ->login()
            ->middleware(['web'])
            ->authMiddleware([Authenticate::class])
            ->plugin(FilamentPasskeysPlugin::make());
    }
}
