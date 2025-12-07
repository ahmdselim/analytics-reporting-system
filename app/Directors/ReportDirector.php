<?php

namespace App\Directors;

use App\Contracts\ReportBuilderInterface;
use App\Data\ReportData;

class ReportDirector
{
    public function build(ReportBuilderInterface $builder, ReportData $config): ReportBuilderInterface
    {
        return $builder
            ->setConfig($config)
            ->reset()
            ->setDateRange()
            ->setColumns()
            ->applyFilters()
            ->fetchData()
            ->applyGrouping()
            ->addSummary()
            ->addCharts()
            ->export();
    }
}