<?php

namespace App\Builders;

use App\Export\ExportResolver;

class SalesReportBuilder extends ReporterBaseBuilder
{
    protected ExportResolver $exportResolver;

    public function __construct(ExportResolver $exportResolver)
    {
        parent::__construct();
        $this->exportResolver = $exportResolver;
    }

    /**
     * @return array
     */
    protected function allowedColumns(): array
    {
        return [
            'order_id',
            'customer_name',
            'product_name',
            'quantity',
            'total_price',
            'order_date',
            'status',
        ];
    }

    /**
     * @return array
     */
    protected function allowedFiltersFields(): array
    {
        return [
            'status',
            'customer_name',
            'product_name',
            'date_range',
        ];
    }

    public function fetchData(): ReporterBaseBuilder
    {
        // call repository or service to get data based on $this->reporterData and resolved params
        // For demonstration, we'll just return an empty array
        return $this;
    }

    public function export(): self
    {
        $strategy = $this->exportResolver->resolve($this->reporterData->format);

        $strategy->export(
            data: $this->reporterData,
            columns: $this->resolvedColumns,
            filters: $this->resolvedFilters,
            dateRange: $this->resolvedDateRange
        );
        return $this;
    }
}