<?php

namespace App\Enums;

enum ReportTypeEnum: string
{
    case SALES = 'sales';
    case CAMPAIGN = 'campaign';
    case FINANCE = 'finance';
}
