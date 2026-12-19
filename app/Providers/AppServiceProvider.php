<?php

namespace App\Providers;

use App\Models\InspectionBooking;
use App\Models\ShowroomSetting;
use App\Models\Submission;
use App\Models\WhatsappAdmin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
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
        Carbon::setLocale('id');

        View::composer(['layouts.app', 'public.*'], function ($view): void {
            if (! Schema::hasTable('showroom_settings') || ! Schema::hasTable('whatsapp_admins')) {
                $view->with([
                    'showroomSettings' => [],
                    'activeWaAdmins' => collect(),
                ]);

                return;
            }

            $view->with([
                'showroomSettings' => ShowroomSetting::getAllCached(),
                'activeWaAdmins' => WhatsappAdmin::query()->active()->orderBy('id')->get(),
            ]);
        });

        View::composer(['layouts.admin', 'admin.*'], function ($view): void {
            if (! Schema::hasTable('submissions') || ! Schema::hasTable('inspection_bookings')) {
                $view->with('pendingSubmissionsCount', 0);

                return;
            }

            $pendingSubs = Submission::query()
                ->ofType([Submission::TYPE_SELL, Submission::TYPE_CONSIGNMENT, Submission::TYPE_TRADE_IN])
                ->where('status', Submission::STATUS_PENDING)
                ->count();
            $pendingBookings = InspectionBooking::query()->where('status', 'pending')->count();

            $view->with('pendingSubmissionsCount', $pendingSubs + $pendingBookings);
        });
    }
}
