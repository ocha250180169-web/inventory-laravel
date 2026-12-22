<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Tampilan pagination sendiri (tanpa Tailwind/Bootstrap).
        Paginator::defaultView('vendor.pagination.inventory');

        // @rupiah($angka) -> Rp 1.250.000
        Blade::directive('rupiah', fn ($expression) => "<?php echo 'Rp ' . number_format((float) ($expression), 0, ',', '.'); ?>");
    }
}
