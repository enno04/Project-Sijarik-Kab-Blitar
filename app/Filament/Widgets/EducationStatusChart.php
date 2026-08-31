<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class EducationStatusChart extends ChartWidget
{
    protected ?string $heading = 'Education Status Chart';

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
