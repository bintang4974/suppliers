<?php

namespace App\Providers;

use App\Contracts\Repositories\LayerRepositoryInterface;
use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Contracts\Services\ImportExportServiceInterface;
use App\Contracts\Services\LayerServiceInterface;
use App\Contracts\Services\LayupServiceInterface;
use App\Contracts\Services\SupplierServiceInterface;
use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Policies\LayerPolicy;
use App\Policies\LayupPolicy;
use App\Policies\SupplierPolicy;
use App\Repositories\LayerRepository;
use App\Repositories\LayupRepository;
use App\Repositories\SupplierRepository;
use App\Services\ImportExportService;
use App\Services\LayerService;
use App\Services\LayupService;
use App\Services\SupplierService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repositories
        $this->app->bind(SupplierRepositoryInterface::class, SupplierRepository::class);
        $this->app->bind(LayupRepositoryInterface::class, LayupRepository::class);
        $this->app->bind(LayerRepositoryInterface::class, LayerRepository::class);

        // Services
        $this->app->bind(SupplierServiceInterface::class, SupplierService::class);
        $this->app->bind(LayupServiceInterface::class, LayupService::class);
        $this->app->bind(LayerServiceInterface::class, LayerService::class);
        $this->app->bind(ImportExportServiceInterface::class, ImportExportService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Supplier::class, SupplierPolicy::class);
        Gate::policy(CltLayup::class, LayupPolicy::class);
        Gate::policy(CltLayer::class, LayerPolicy::class);
    }
}
