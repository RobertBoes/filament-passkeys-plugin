<?php

declare(strict_types=1);

namespace RobertBoes\FilamentPasskeys\Filament\Pages;

use BackedEnum;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Components\Attributes\Unexposed;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Laravel\Passkeys\Contracts\PasskeyUser;

class ManagePasskeys extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected static ?string $slug = 'passkeys';

    protected string $view = 'filament-passkeys::filament.pages.manage-passkeys';

    public function getLayout(): string
    {
        return 'filament-panels::components.layout.simple';
    }

    public function hasLogo(): bool
    {
        return false;
    }

    public static function getNavigationLabel(): string|Htmlable
    {
        return static::$navigationLabel
            ?? static::$title
            ?? __('filament-passkeys::passkeys.section.heading');
    }

    #[Unexposed]
    public function getTitle(): string|Htmlable
    {
        return static::$title ?? __('filament-passkeys::passkeys.section.heading');
    }

    #[Unexposed]
    public function getSubheading(): string|Htmlable|null
    {
        return $this->subheading ?? __('filament-passkeys::passkeys.section.description');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function getUrl(array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null, bool $shouldGuessMissingParameters = false, ?string $configuration = null): string
    {
        unset($parameters['tenant']);

        $panelInstance = blank($panel)
            ? Filament::getCurrentOrDefaultPanel()
            : Filament::getPanel($panel);

        return route(static::getRouteName($panelInstance), $parameters, $isAbsolute);
    }

    protected function getViewData(): array
    {
        $user = filament()->auth()->user();

        return [
            'passkeys' => $user instanceof PasskeyUser
                ? $user->passkeys()->latest()->get()
                : collect(),
        ];
    }
}
