<?php

namespace App\Providers;

use App\Models\BlogPost;
use App\Models\Fixture;
use App\Services\PageContentService;
use App\Services\PageImageService;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View as ViewContract;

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
        $this->configureDefaults();
        $this->registerViewComposers();
    }

    protected function registerViewComposers(): void
    {
        View::composer('welcome', function (ViewContract $view): void {
            $view->with([
                'recentFixtures' => Fixture::query()
                    ->orderByDesc('start')
                    ->limit(3)
                    ->get(),
                'latestPosts' => BlogPost::query()
                    ->latest()
                    ->limit(3)
                    ->get(),
            ]);
        });

        View::composer([
            'welcome',
            'committee',
            'components.header',
            'components.footer',
            'components.page-banner',
        ], function (ViewContract $view): void {
            $view->with('pageImages', app(PageImageService::class));
        });

        View::composer([
            'welcome',
            'about-us',
            'committee',
            'external-links',
            'training-sessions',
            'components.where-do-we-train',
            'components.footer',
        ], function (ViewContract $view): void {
            $view->with('pageContents', app(PageContentService::class));
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Model::shouldBeStrict();
        Model::unguard();

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
