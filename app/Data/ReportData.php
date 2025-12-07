<?php

namespace App\Data;

use App\Enums\ReportDateRangeEnum;
use App\Enums\ReportFilterOperatorEnum;
use App\Enums\ReportFormatEnum;
use App\Enums\ReportTypeEnum;
use Illuminate\Validation\Rule;
use Spatie\LaravelData\Data;

class ReportData extends Data
{
    public function __construct(
        public ReportTypeEnum $type,
        public ReportDateRangeEnum $dateRange,
        public array $columns,
        public string $format,
        public ?array $customDate = null,
        public array $filters = [],
        public ?string $groupBy = null,
        public bool $withCharts = false,
        public bool $withSummary = false,
    ) {
    }

    public static function rules(): array
    {
        return [
            'type' => ['required', Rule::in(array_column(ReportTypeEnum::cases(), 'value'))],

            'dateRange' => ['required', Rule::in(array_column(ReportDateRangeEnum::cases(), 'value'))],

            'customDate.from' => ['required_if:dateRange,custom', 'date'],
            'customDate.to' => ['required_if:dateRange,custom', 'date', 'after_or_equal:customDate.from'],

            'columns' => ['required', 'array', 'min:1'],
            'columns.*' => ['string'],

            'format' => ['required', Rule::in(array_column(ReportFormatEnum::cases(), 'value'))],

            'filters' => ['nullable', 'array'],
            'filters.*.field' => ['required_with:filters'],
            'filters.*.operator' => [
                'required_with:filters',
                Rule::in(array_column(ReportFilterOperatorEnum::cases(), 'value'))
            ],
            'filters.*.value' => ['required_with:filters'],

            'groupBy' => ['nullable'],

            'withCharts' => ['boolean'],
            'withSummary' => ['boolean']
        ];
    }
}