<x-filament-panels::page.simple>
    <x-filament-panels::auth.card>
        <form method="POST" action="{{ route('filament.panel.auth.login') }}" class="space-y-6">
            @csrf

            {{ $this->form }}

            <x-filament::button type="submit" form="login" class="w-full" color="primary">
                {{ __('filament-panels::pages/auth/login.form.actions.submit.label') }}
            </x-filament::button>
        </form>
    </x-filament-panels::auth.card>
</x-filament-panels::page.simple>
