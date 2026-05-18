<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    /**
     * Return a distinct list of all regions that have at least one
     * active healthcare facility, sorted alphabetically.
     */
    public function regions(): JsonResponse
    {
        $regions = Facility::query()
            ->where('is_active', true)
            ->distinct()
            ->orderBy('region')
            ->pluck('region');

        return response()->json($regions);
    }

    /**
     * Search facilities.
     *
     * Query params:
     *   region  – filter by region name (partial, case-insensitive)
     *   name    – filter by facility name (partial, case-insensitive, fulltext)
     *   type    – filter by facility type (exact)
     *   per_page – results per page (default 50, max 200)
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'region'    => ['nullable', 'string'],
            'name'      => ['nullable', 'string', 'min:2'],
            'type'      => ['nullable', 'string'],
            'per_page'  => ['nullable', 'integer', 'min:1', 'max:200'],
        ]);

        $query = Facility::query()
            ->where('is_active', true)
            ->orderBy('name');

        if ($region = $request->query('region')) {
            $query->where('region', 'like', '%'.$region.'%');
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        if ($name = $request->query('name')) {
            $query->whereFullText('name', $name)
                  ->orWhere('name', 'like', '%'.$name.'%');
        }

        $perPage = (int) ($request->query('per_page', 50));
        $results = $query->paginate($perPage);

        return response()->json($results);
    }
}
