<?php

namespace App\Contracts;

interface ReportBuilderInterface
{
    public function reset(): self;

    public function setDateRange(): self;

    public function setColumns(): self;

    public function applyFilters(): self;

    public function addSummary(): self;

    public function addCharts(): self;

    public function export(): self;

    public function setFormat(): self;

    public function applyGrouping(): self;

    public function fetchData(): self;
}