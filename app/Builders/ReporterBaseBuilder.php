<?php

namespace App\Builders;

use App\Contracts\ReportBuilderInterface;
use App\Data\ReportData;
use App\Enums\ReportDateRangeEnum;
use Carbon\Carbon;
use JsonSerializable;

abstract class ReporterBaseBuilder implements ReportBuilderInterface, JsonSerializable
{
    public ReportData $reporterData;

    public ?array $resolvedDateRange = null;
    public ?array $resolvedColumns = null;
    public ?array $resolvedFilters = null;
    protected ?string $filePath = null;

    abstract protected function allowedColumns(): array;

    abstract protected function allowedFiltersFields(): array;

    public function __construct()
    {
//        $this->reset();
    }

    public function toArray(): array
    {
        return [
            'file' => $this->filePath,
            'reporterData' => $this->reporterData,
            'resolvedDateRange' => $this->resolvedDateRange,
            'resolvedColumns' => $this->resolvedColumns,
            'resolvedFilters' => $this->resolvedFilters,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }


    /**
     * @return self
     */
    public function reset(): self
    {
        $this->reporterData = new ReportData(
            $this->reporterData->type,
            $this->reporterData->dateRange,
            $this->reporterData->columns,
            $this->reporterData->format,
            $this->reporterData->customDate,
            $this->reporterData->filters,
            $this->reporterData->groupBy,
            $this->reporterData->withCharts,
            $this->reporterData->withSummary,
        );
        $this->resolvedDateRange = null;
        $this->resolvedColumns = null;
        $this->resolvedFilters = null;
        return $this;
    }

    /**
     * @param ReportData $data
     * @return self
     */
    public function setConfig(ReportData $data): self
    {
        $this->reporterData = $data;
        return $this;
    }


    /**
     * @return self
     */
    public function setDateRange(): self
    {
        $now = now();

        $this->resolvedDateRange = match ($this->reporterData->dateRange) {
            ReportDateRangeEnum::LAST_WEEK => [
                'start' => $now->copy()->subDays(7),
                'end' => $now->copy(),
            ],
            ReportDateRangeEnum::LAST_MONTH => [
                'start' => $now->copy()->subMonth(),
                'end' => $now->copy(),
            ],
            ReportDateRangeEnum::LAST_QUARTER => [
                'start' => $now->copy()->subMonth(3),
                'end' => $now->copy(),
            ],
            ReportDateRangeEnum::CUSTOM => [
                'start' => isset($this->reporterData->customDate['start'])
                    ? Carbon::parse($this->reporterData->customDate['start'])
                    : null,
                'end' => isset($this->reporterData->customDate['end'])
                    ? Carbon::parse($this->reporterData->customDate['end'])
                    : null,
            ],
//            default => throw new InvalidArgumentException('Invalid date range'),
        };

        return $this;
    }

    /**
     * @return self
     */
    public function setColumns(): self
    {
        $allowedColumns = $this->allowedColumns();

        $selectedColumns = array_values(array_intersect($this->reporterData->columns, $allowedColumns));

//        if (count($selectedColumns) === 0) {
//            throw new InvalidArgumentException('No valid columns selected for this report type.');
//        }
//
//        if (count($selectedColumns) < 5 || count($selectedColumns) > 20) {
//            throw new InvalidArgumentException('Invalid number of columns selected for this report type.');
//        }

        $this->resolvedColumns = $selectedColumns;


        return $this;
    }

    /**
     * @return self
     */
    public function applyFilters(): self
    {
        $allowedFiltersFields = $this->allowedFiltersFields();
        $this->resolvedFilters = [];

        foreach ($this->reporterData->filters as $filter) {
            if (!isset($filter['field'], $filter['operator'], $filter['value'])) {
                continue;
            }


            if (in_array($filter['field'], $allowedFiltersFields)) {
                $this->resolvedFilters[] = [
                    'field' => $filter['field'],
                    'operator' => $filter['operator'],
                    'value' => $filter['value']
                ];
            }
        }

        return $this;
    }

    /**
     * @return self
     */
    public function addSummary(): self
    {
        // TODO: Implement addSummary() method.
        return $this;
    }

    /**
     * @return self
     */
    public function addCharts(): self
    {
        // TODO: Implement addCharts() method.
        return $this;
    }

    public function export(): self
    {
        // TODO: Implement export() method.
        return $this;
    }

    /**
     * @return self
     */
    public function setFormat(): self
    {
        // TODO: Implement setFormat() method.
        return $this;
    }

    /**
     * @return self
     */
    public function applyGrouping(): self
    {
        // TODO: Implement applyGrouping() method.
        return $this;
    }

    /**
     * @return self
     */
    public function fetchData(): self
    {
        // TODO: Implement fetchData() method.
        return $this;
    }
}