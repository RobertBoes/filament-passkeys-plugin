<?php

declare(strict_types=1);

use RobertBoes\FilamentPasskeys\Filament\Pages\ManagePasskeys;
use RobertBoes\FilamentPasskeys\FilamentPasskeysPlugin;

beforeEach(function () {
    // Load the group first, so addLines() overrides it instead of replacing it.
    __('filament-passkeys::passkeys.section.heading');

    app('translator')->addLines([
        'passkeys.section.heading' => 'Toegangssleutels',
        'passkeys.section.description' => 'Log in zonder wachtwoord.',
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
        ->and($page->getSubheading())->toBe('Log in zonder wachtwoord.')
        ->and(ManagePasskeys::getNavigationLabel())->toBe('Toegangssleutels');
});

it('uses the package translations in the schema section', function () {
    $section = FilamentPasskeysPlugin::passkeysSection();

    expect($section->getHeading())->toBe('Toegangssleutels')
        ->and($section->getDescription())->toBe('Log in zonder wachtwoord.');
});
