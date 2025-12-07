<?php

namespace App\Service;

use App\Builders\FinanceReportBuilder;
use App\Builders\SalesReportBuilder;
use App\Directors\ReportDirector;
use App\Enums\ReportTypeEnum;
use App\Export\ExportResolver;

class ReportService
{
    public function generate($data)
    {
        $exportResolver = new ExportResolver();

        // Implementation for generating a report based on $data
        $builder = match ($data->type) {
            ReportTypeEnum::SALES => app(SalesReportBuilder::class),
            ReportTypeEnum::FINANCE => new FinanceReportBuilder(),
            default => throw new \InvalidArgumentException("Unsupported report type: " . $data->type),
        };

        $reportDirector = new ReportDirector();
//        dd($reportDirector->build($builder, $data));



        // here can i handle job dispatching for report generation

        return $reportDirector->build($builder, $data);
    }
}