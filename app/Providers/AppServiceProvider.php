<?php

namespace App\Providers;

use App\Enums\RelationMorphNames;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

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
        Relation::enforceMorphMap([
            RelationMorphNames::NEWS->value => \App\Models\News::class,
            RelationMorphNames::VIDEO->value => \App\Models\Video::class,
        ]);
    }
}
