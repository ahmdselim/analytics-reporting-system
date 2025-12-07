<?php

namespace App\Providers;

use App\Builders\ReporterBaseBuilder;
use App\Builders\SalesReportBuilder;
use App\Contracts\ReportBuilderInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // bind reporter builder interface to concrete implementations
        $this->app->bind(ReportBuilderInterface::class, SalesReportBuilder::class);
        $this->app->bind(ReportBuilderInterface::class, ReporterBaseBuilder::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
