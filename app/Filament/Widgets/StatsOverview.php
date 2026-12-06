<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
        Stat::make('Total Bookings', \App\Models\Booking::count())
                ->label('Total Bookings')
                ->description('Total number of bookings'),
            Stat::make('Total Payments', \App\Models\Payment::count())
                ->label('Total Payments')
                ->value(\App\Models\Payment::count())
                ->description('Total number of payments'),
            Stat::make('Total Services', \App\Models\Service::count())
                ->label('Total Services')
                ->value(\App\Models\Service::count())
                ->description('Total number of services'),
            Stat::make('Total Customers', \App\Models\Customer::count())
                ->label('Total Customers')
                ->value(\App\Models\Customer::count())
                ->description('Total number of customers'),
        ];
    }
}
