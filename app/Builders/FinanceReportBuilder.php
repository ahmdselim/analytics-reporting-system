<?php

namespace App\Builders;

class FinanceReportBuilder extends ReporterBaseBuilder
{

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
}