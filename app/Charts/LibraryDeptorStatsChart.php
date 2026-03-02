<?php

namespace App\Charts;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class LibraryDeptorStatsChart extends Chart
{
    public function __construct(array $data = [])
    {
        parent::__construct();

        $this->labels([
            __('Total Deleted'),
            __('Total Given'),
            __('Total Taken'),
            __('Total Overdue'),
            __('Total All'),
        ]);

        $this->dataset(__('Books debtors statistics'), 'line', [
            $data['total_deleted'] ?? 0,
            $data['total_given'] ?? 0,
            $data['total_taken'] ?? 0,
            $data['total_overdue'] ?? 0,
            $data['total_all'] ?? 0,
        ])
            ->color('rgba(54, 162, 235, 1)')
            ->backgroundcolor('rgba(54, 162, 235, 0.2)')
            ->fill(true)
            ->lineTension(0.3);
    }

}
