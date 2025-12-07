<?php

namespace App\Enums;

enum ReportFormatEnum: string
{
    case PDF = 'pdf';
    case EXCEL = 'excel';
    case CSV = 'csv';
}
