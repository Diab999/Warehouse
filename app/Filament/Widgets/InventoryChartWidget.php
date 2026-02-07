<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class InventoryChartWidget extends ChartWidget
{
    protected ?string $heading = 'Inventory Levels Overview';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'In Stock',
                    'data' => [65, 59, 80, 81, 56, 55, 40],
                    'backgroundColor' => 'rgba(34, 197, 94, 0.2)',
                    'borderColor' => 'rgb(34, 197, 94)',
                ],
                [
                    'label' => 'Low Stock',
                    'data' => [28, 48, 40, 19, 86, 27, 90],
                    'backgroundColor' => 'rgba(245, 158, 11, 0.2)',
                    'borderColor' => 'rgb(245, 158, 11)',
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
