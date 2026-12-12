<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class RevenueChart extends ChartWidget
{
    protected ?string $heading = 'Выручка по дням';

    protected ?string $pollingInterval = null;



    protected function getData(): array
    {
        $start = today()->subDays(2);
        $end = today()->addDays(10);

        $dates = collect(range(0, 7))
            ->map(fn ($day) => $start->copy()->addDays($day));

        $revenue = Booking::query()
            ->selectRaw('DATE(date) as day, SUM(total_price) as total')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->groupBy('day')
            ->pluck('total', 'day');

        return [
            'datasets' => [
                [
                    'label' => 'Выручка',
                    'data' => $dates->map(
                        fn ($date) => (float) ($revenue->get($date->toDateString(), 0))
                    )->all(),
                    'borderColor' => '#32287E',
                    'backgroundColor' => '#32287E',
                ],
            ],
            'labels' => $dates->map(fn ($date) => $date->format('d.m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
