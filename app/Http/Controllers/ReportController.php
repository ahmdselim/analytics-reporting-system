<?php

namespace App\Http\Controllers;

use App\Data\ReportData;
use App\Service\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function generate(Request $request): JsonResponse
    {
        $config = ReportData::from($request);

        $generator = $this->reportService->generate($config);

        return response()->json([
            'result' => $generator,
        ]);
    }
}