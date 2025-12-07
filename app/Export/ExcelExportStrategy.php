<?php

namespace App\Export;

use App\Contracts\ExportStrategyInterface;

class ExcelExportStrategy implements ExportStrategyInterface
{

    /**
     * @return string
     */
    public function export($data, $columns, $filters, $dateRange): string
    {
        // TODO: Implement export() method.
        return 'Exporting report as EXCEL';
    }
}