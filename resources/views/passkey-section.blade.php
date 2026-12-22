<x-filament::section
    :heading="__('filament-passkeys::passkeys.section.heading')"
    :description="__('filament-passkeys::passkeys.section.description')"
    icon="heroicon-o-key"
    compact
    divided
    secondary
    style="margin-top: calc(var(--spacing) * 6);"
>
    @include('filament-passkeys::passkey-manager', ['passkeys' => $passkeys])
</x-filament::section>
