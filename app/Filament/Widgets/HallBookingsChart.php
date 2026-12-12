<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Hall;
use Filament\Widgets\ChartWidget;

class HallBookingsChart extends ChartWidget
{
    protected ?string $heading = 'Загрузка залов по дням';

    protected ?string $pollingInterval = null;

    protected function getData(): array
    {
        $start = today()->subDays(2);
        $end = today()->addDays(10);

        $dates = collect(range(0, 7))
            ->map(fn ($day) => $start->copy()->addDays($day));

        $labels = $dates->map(fn ($date) => $date->format('d.m'))->all();

        $halls = Hall::query()->orderBy('id')->get();

        $bookings = Booking::query()
            ->selectRaw('DATE(date) as day, hall_id, COUNT(*) as total')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->groupBy('day', 'hall_id')
            ->get()
            ->groupBy('hall_id')
            ->map(fn ($items) => $items->keyBy('day'));

        $datasets = [];

        $colors = [
            '#32287E',
            '#D97706',
            '#059669',
        ];

        foreach ($halls as $index => $hall) {
            $hallBookings = $bookings->get($hall->id, collect());

            $datasets[] = [

                'borderColor' => $colors[$index % count($colors)],
                'backgroundColor' => $colors[$index % count($colors)],
                'label' => $hall->name,
                'data' => $dates->map(
                    fn ($date) => (int) ($hallBookings->get($date->toDateString())?->total ?? 0)
                )->all(),
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
