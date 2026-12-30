<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::where('status', 'active');

        $allCount = (clone $query)->count();
        $lostCount = (clone $query)->where('type', 'lost')->count();
        $foundCount = (clone $query)->where('type', 'found')->count();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('category', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('campus_location', 'like', "%{$keyword}%")
                    ->orWhere('campus_region', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('region')) {
            $query->where('campus_region', $request->region);
        }

        if ($request->filled('location')) {
            $query->where('campus_location', $request->location);
        }

        if ($request->filled('type') && in_array($request->type, ['lost', 'found'])) {
            $query->where('type', $request->type);
        }
        $items = $query->latest('reported_at')
            ->paginate(9)
            ->withQueryString();

        return view('catalog', compact('items', 'allCount', 'lostCount', 'foundCount'));
    }
}