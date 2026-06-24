<?php

namespace App\Http\Controllers;

use App\Models\Point;
use App\Models\Polyline;
use App\Models\Polygon;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    private function getModel(string $type)
    {
        return match ($type) {
            'LineString' => Polyline::class,
            'Polygon', 'Rectangle', 'Circle' => Polygon::class,
            default => Point::class,
        };
    }

    private function getImagePath()
    {
        $path = public_path('storage/images');
        if (!is_dir($path)) mkdir($path, 0777, true);
        return $path;
    }

    public function index()
    {
        return view('map');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string',
            'geometry' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $validated['type'] . '.' . $image->getClientOriginalExtension();
            $image->move($this->getImagePath(), $imageName);
            $validated['image'] = $imageName;
        }

        $model = $this->getModel($validated['type']);
        $feature = $model::create($validated);
        return response()->json($feature, 201);
    }

    public function show(Request $request, $id)
    {
        // If type is provided, search only in that table
        if ($type = $request->query('type')) {
            $model = $this->getModel($type);
            if ($f = $model::find($id)) {
                $f->type = $type;
                return response()->json($f);
            }
            abort(404);
        }

        // Fallback: try all tables
        foreach ([Point::class, Polyline::class, Polygon::class] as $model) {
            if ($f = $model::find($id)) {
                $f->type = match ($model) {
                    Polyline::class => 'LineString',
                    Polygon::class => 'Polygon',
                    default => 'Point',
                };
                return response()->json($f);
            }
        }
        abort(404);
    }

    public function update(Request $request, $id)
    {
        // Get type from query or request
        $type = $request->query('type') ?? $request->input('type');

        // Find in the right table
        $feature = null;
        if ($type) {
            $model = $this->getModel($type);
            $feature = $model::find($id);
        } else {
            foreach (['Point' => Point::class, 'LineString' => Polyline::class, 'Polygon' => Polygon::class] as $t => $model) {
                if ($f = $model::find($id)) { $feature = $f; $type = $t; break; }
            }
        }
        if (!$feature) abort(404);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'type' => 'sometimes|string',
            'geometry' => 'sometimes|string',
            'image' => 'nullable',
        ]);

        // Handle image removal
        $imageRemoved = false;
        if ($request->has('image') && ($request->image === '' || $request->image === null)) {
            if ($feature->image && file_exists(public_path('storage/images/' . $feature->image))) {
                unlink(public_path('storage/images/' . $feature->image));
            }
            $validated['image'] = null;
            $imageRemoved = true;
        }

        // Handle new image upload
        if ($request->hasFile('image')) {
            if ($feature->image && file_exists(public_path('storage/images/' . $feature->image))) {
                unlink(public_path('storage/images/' . $feature->image));
            }
            $image = $request->file('image');
            $imageName = time() . '_' . ($validated['type'] ?? $type) . '.' . $image->getClientOriginalExtension();
            $image->move($this->getImagePath(), $imageName);
            $validated['image'] = $imageName;
        } elseif (!$imageRemoved) {
            unset($validated['image']);
        }

        $feature->update($validated);
        return response()->json($feature);
    }

    public function destroy($id)
    {
        foreach ([Point::class, Polyline::class, Polygon::class] as $model) {
            if ($f = $model::find($id)) { $f->delete(); return response()->json(null, 204); }
        }
        abort(404);
    }

    public function all()
    {
        return response()->json([
            'points' => Point::all(),
            'polylines' => Polyline::all(),
            'polygons' => Polygon::all(),
        ]);
    }
}
