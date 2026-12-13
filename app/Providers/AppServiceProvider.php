<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Profile;
use App\Models\SocialLink;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer(['layouts.public', 'pages.*'], function ($view) {
            $view->with([
                'profile' => Profile::current(),
                'socialLinks' => SocialLink::query()->active()->get(),
                'navCategories' => Category::query()->orderBy('name')->take(6)->get(),
            ]);
        });
    }
}
