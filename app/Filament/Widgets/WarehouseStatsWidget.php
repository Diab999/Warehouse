<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WarehouseStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Products', '0')
                ->description('Products in inventory')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),
            
            Stat::make('Low Stock Items', '0')
                ->description('Items below minimum threshold')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('warning'),
            
            Stat::make('Active Suppliers', '0')
                ->description('Suppliers with active contracts')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('info'),
            
            Stat::make('Pending Orders', '0')
                ->description('Purchase orders pending')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('danger'),
        ];
    }
}
