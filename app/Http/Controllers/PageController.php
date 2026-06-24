<?php

namespace App\Http\Controllers;

use App\Models\Point;
use App\Models\Polyline;
use App\Models\Polygon;

class PageController extends Controller
{
    public function landingpage()
    {
        return view('home', [
            'title' => 'PGWL - SIG',
            'points_count' => Point::count(),
            'polylines_count' => Polyline::count(),
            'polygons_count' => Polygon::count(),
            'total_count' => Point::count() + Polyline::count() + Polygon::count(),
        ]);
    }

    public function tabel()
    {
        return view('table', [
            'title' => 'Tabel Data',
            'points' => Point::all(),
            'polylines' => Polyline::all(),
            'polygons' => Polygon::all(),
        ]);
    }
}
