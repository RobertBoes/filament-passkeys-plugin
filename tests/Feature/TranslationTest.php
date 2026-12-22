<?php

declare(strict_types=1);

use RobertBoes\FilamentPasskeys\Filament\Pages\ManagePasskeys;

beforeEach(function () {
    // Load the group first, so addLines() overrides it instead of replacing it.
    __('filament-passkeys::passkeys.section.heading');

    app('translator')->addLines([
        'passkeys.section.heading' => 'Toegangssleutels',
        'passkeys.section.description' => 'Log in zonder wachtwoord.',
        'passkeys.page.description' => 'Beheer je toegangssleutels.',
    ], 'en', 'filament-passkeys');
});

it('uses the package translations in the profile page section', function () {
    expect(view('filament-passkeys::passkey-section', ['passkeys' => collect()])->render())
        ->toContain('Toegangssleutels')
        ->toContain('Log in zonder wachtwoord.');
});

it('uses the package translations on the manage page', function () {
    $page = new ManagePasskeys();

    expect($page->getTitle())->toBe('Toegangssleutels')
        ->and($page->getSubheading())->toBe('Beheer je toegangssleutels.');
});
