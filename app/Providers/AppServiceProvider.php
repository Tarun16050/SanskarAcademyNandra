<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
         // Browser ka "Please fill out this field" popup band — Laravel ka validation dikhega
        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn (): string => <<<'HTML'
                <script>
                    const svpsNoValidate = () =>
                        document.querySelectorAll('form').forEach(f => f.setAttribute('novalidate', ''));
                    document.addEventListener('DOMContentLoaded', svpsNoValidate);
                    document.addEventListener('livewire:navigated', svpsNoValidate);
                    new MutationObserver(svpsNoValidate).observe(document.body, { childList: true, subtree: true });
                </script>
            HTML,
        );
    }
}
