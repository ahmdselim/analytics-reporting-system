<?php

namespace App\Export;

use App\Contracts\ExportStrategyInterface;

class PdfExportStrategy implements ExportStrategyInterface
{

    /**
     * @return string
     */
    public function export($data, $columns, $filters, $dateRange): string
    {
        // TODO: Implement export() method.
        return 'Exporting report as PDF';
    }
}