<?php

namespace App\Contracts;

interface ExportStrategyInterface
{
     public function export($data, $columns, $filters, $dateRange): string;
}