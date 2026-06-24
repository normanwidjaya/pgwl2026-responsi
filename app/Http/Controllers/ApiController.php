<?php

namespace App\Http\Controllers;

use App\Models\Point;
use App\Models\Polyline;
use App\Models\Polygon;

class ApiController extends Controller
{
    private function toGeoJSON($features, $type)
    {
        $geojson = ['type' => 'FeatureCollection', 'features' => []];
        foreach ($features as $f) {
            $geometry = is_string($f->geometry) ? json_decode($f->geometry, true) : $f->geometry;
            $geojson['features'][] = [
                'type' => 'Feature',
                'geometry' => $geometry,
                'properties' => [
                    'id' => $f->id,
                    'name' => $f->name,
                    'description' => $f->description,
                    'image' => $f->image ?? null,
                    'type' => $type,
                    'created_at' => $f->created_at,
                    'updated_at' => $f->updated_at,
                ],
            ];
        }
        return response()->json($geojson, 200, [], JSON_NUMERIC_CHECK);
    }

    public function geojsonPoints()
    {
        return $this->toGeoJSON(Point::all(), 'Point');
    }

    public function geojsonPolylines()
    {
        return $this->toGeoJSON(Polyline::all(), 'LineString');
    }

    public function geojsonPolygons()
    {
        return $this->toGeoJSON(Polygon::all(), 'Polygon');
    }
}
