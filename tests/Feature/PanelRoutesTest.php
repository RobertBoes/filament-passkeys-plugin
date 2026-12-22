<?php

declare(strict_types=1);

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

const CONFIRM_ROUTE = 'filament.test.filament-passkeys.confirm-password.store';
const STATUS_ROUTE = 'filament.test.filament-passkeys.confirm-password.status';

function panelUser(int $id = 1): PanelUser
{
    return (new PanelUser())->forceFill([
        'id' => $id,
        'password' => Hash::make('correct-password'),
    ]);
}

it('rejects guests on the password confirmation routes', function () {
    $this->postJson(route(CONFIRM_ROUTE), ['password' => 'correct-password'])->assertUnauthorized();
    $this->getJson(route(STATUS_ROUTE))->assertUnauthorized();
});

it('confirms the password through the panel route', function () {
    $this->actingAs(panelUser())
        ->postJson(route(CONFIRM_ROUTE), ['password' => 'correct-password'])
        ->assertNoContent();

    $this->getJson(route(STATUS_ROUTE))->assertJson(['confirmed' => true]);
});

it('limits password guesses per user', function () {
    $this->actingAs(panelUser(1));

    foreach (range(1, 6) as $attempt) {
        $this->postJson(route(CONFIRM_ROUTE), ['password' => 'wrong'])->assertUnprocessable();
    }

    $this->postJson(route(CONFIRM_ROUTE), ['password' => 'correct-password'])->assertTooManyRequests();
    $this->getJson(route(STATUS_ROUTE))->assertJson(['confirmed' => false]);

    $this->actingAs(panelUser(2))
        ->postJson(route(CONFIRM_ROUTE), ['password' => 'correct-password'])
        ->assertNoContent();
});

class PanelUser extends Authenticatable implements FilamentUser
{
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }
}
