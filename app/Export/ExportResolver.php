<?php

namespace App\Export;

use App\Contracts\ExportStrategyInterface;
use App\Enums\ReportFormatEnum;

class ExportResolver
{
    public function resolve(string $format): ExportStrategyInterface
    {
        $formatEnum = ReportFormatEnum::from($format);

        return match ($formatEnum) {
            ReportFormatEnum::PDF => new PdfExportStrategy(),
            ReportFormatEnum::CSV => new CsvExportStrategy(),
            ReportFormatEnum::EXCEL => new ExcelExportStrategy(),
            default => throw new \InvalidArgumentException("Unsupported export format: $format"),
        };
    }
}