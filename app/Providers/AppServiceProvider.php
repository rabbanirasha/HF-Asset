<?php

namespace App\Providers;

use Livewire\Livewire;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades;
// use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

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
        $route_results_rootlevel = DB::table('Security_tblAppMenu')->select('MenuName', 'MenuURL', 'Title')->where([ ['isActive', '=', '1'], ['isNavigable', '=', '1'], ['MenuURL', 'not like', '%/payment/%'],['MenuURL', 'not like', '%/corpactions/%'] ])->get();
        $route_results_payment = DB::table('Security_tblAppMenu')->select('MenuName', 'MenuURL', 'Title')->where([ ['isActive', '=', '1'], ['isNavigable', '=', '1'], ['MenuURL', 'like', '%payment%'] ])->get();
        $route_results_corpactions = DB::table('Security_tblAppMenu')->select('MenuName', 'MenuURL', 'Title')->where([ ['isActive', '=', '1'], ['isNavigable', '=', '1'], ['MenuURL', 'like', '%corpactions%'] ])->get();
        
        View::share(compact('route_results_rootlevel', 'route_results_payment', 'route_results_corpactions'));

        // Facades\View::composer('layouts.app', function (View $view) use ($route_results_rootlevel, $route_results_payment, $route_results_corpactions) {
        //     $view->with(compact('route_results_rootlevel', 'route_results_payment', 'route_results_corpactions'));
        // });
    }
}
