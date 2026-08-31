<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class DemographyChart extends ChartWidget
{
    protected ?string $heading = 'Demography Chart';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
