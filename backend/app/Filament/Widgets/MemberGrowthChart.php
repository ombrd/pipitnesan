<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Widgets\ChartWidget;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Grid;
use Carbon\Carbon;

class MemberGrowthChart extends ChartWidget implements HasForms
{
    use InteractsWithForms;

    protected static ?string $heading = 'Member Growth & Registrations';

    public $month;
    public $year;

    public function mount(): void
    {
        $this->month = now()->month;
        $this->year = now()->year;
    }

    protected function getFormSchema(): array
    {
        return [
            Grid::make(2)
                ->schema([
                    Select::make('month')
                        ->options([
                            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
                        ])
                        ->reactive()
                        ->afterStateUpdated(fn ($state) => $this->month = $state),
                    Select::make('year')
                        ->options(array_combine(range(2025, now()->year), range(2025, now()->year)))
                        ->reactive()
                        ->afterStateUpdated(fn ($state) => $this->year = $state),
                ]),
        ];
    }

    protected function getData(): array
    {
        $month = $this->month ?? now()->month;
        $year = $this->year ?? now()->year;

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        $daysInMonth = $startDate->daysInMonth;
        $labels = [];
        $values = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create($year, $month, $day)->toDateString();
            $labels[] = $date;
            $values[] = Member::whereDate('created_at', $date)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'New Members',
                    'data' => $values,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
