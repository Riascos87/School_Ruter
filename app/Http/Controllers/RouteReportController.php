<?php

namespace App\Http\Controllers;

use App\Models\SchoolRoute;
use Barryvdh\DomPDF\Facade\Pdf;

class RouteReportController extends Controller
{
    public function download()
    {
        $routes = SchoolRoute::query()
            ->with(['driver', 'monitor'])
            ->withCount('students')
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('reports.routes', [
            'routes' => $routes,
            'generatedAt' => now(),
        ])->setPaper('letter', 'landscape');

       return $pdf->download(
    'reporte-rutas-'.now()->format('Y-m-d_His').'.pdf'
);
    }
}