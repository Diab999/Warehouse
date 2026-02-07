<x-filament-panels::page.simple>
    <div class="fi-simple-layout">
        <div class="fi-simple-main">
            <div class="fi-simple-main-content">
                <div class="mx-auto flex w-full max-w-md flex-col items-center justify-center space-y-6">
                    <div class="space-y-2 text-center">
                        <h1 class="text-2xl font-semibold tracking-tight">
                            Sales Portal Login
                        </h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Access your sales dashboard and manage invoices.
                        </p>
                    </div>
                    
                    <div class="w-full">
                        {{ $this->form }}
                    </div>
                    
                    <div class="flex items-center justify-center">
                        <x-filament::button
                            type="submit"
                            form="authenticate"
                            class="w-full"
                        >
                            {{ __('filament-panels::pages/auth/login.form.actions.authenticate.label') }}
                        </x-filament::button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page.simple>