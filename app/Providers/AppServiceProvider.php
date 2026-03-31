<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\View;
use App\Models\Settings;
use App\Models\Lead;
use App\Models\Admin;
use App\Models\Staff;
use App\Models\ScholarshipProgram;
use App\Models\ScholarshipApplication;
use App\Observers\LeadObserver;
use App\Observers\ScholarshipProgramObserver;
use App\Observers\ScholarshipApplicationObserver;
use App\Observers\StaffObserver;
use App\Observers\AdminCacheObserver;
use App\Models\CallRecord;
use App\Observers\CallRecordObserver;
use App\Models\CallReview;
use App\Observers\CallReviewObserver;
use App\Http\ViewComposers\LayoutDataComposer;

use Illuminate\Support\Facades\URL;


class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('csp-nonce', function () {
            return Str::random(32);
        });
    }


    public function boot()
    {
        if (app()->environment('local')) {
            URL::forceScheme('http');
        } 
        // ✅ حل واحد مركزي
        View::composer('layouts.Dashboard', LayoutDataComposer::class);
        
        Admin::observe(AdminCacheObserver::class);
        Lead::observe(LeadObserver::class);
        Staff::observe(StaffObserver::class);
        CallRecord::observe(CallRecordObserver::class);
        CallReview::observe(CallReviewObserver::class);
        // app/Providers/AppServiceProvider.php
    ScholarshipProgram::observe(ScholarshipProgramObserver::class);
    ScholarshipApplication::observe(ScholarshipApplicationObserver::class);

    }
 
}