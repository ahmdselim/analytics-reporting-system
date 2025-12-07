<?php

namespace App\Enums;

enum ReportDateRangeEnum: string
{
    case LAST_WEEK = 'last_week';
    case LAST_MONTH = 'last_month';
    case LAST_QUARTER = 'last_quarter';
    case CUSTOM = 'custom';
}
