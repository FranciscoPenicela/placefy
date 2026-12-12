<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PropertyCatalogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $typeSlug = $request->string('type')->trim()->toString();
        $listingType = $request->string('listing_type')->trim()->toString();
        $search = $request->string('q')->trim()->toString();

        $properties = Property::query()
            ->with('propertyType', 'coverImage')
            ->where('status', 'available')
            ->when($typeSlug !== '', function ($query) use ($typeSlug) {
                $query->whereHas('propertyType', function ($typeQuery) use ($typeSlug) {
                    $typeQuery->where('slug', $typeSlug);
                });
            })
            ->when(in_array($listingType, ['sale', 'rent'], true), function ($query) use ($listingType) {
                $query->where('listing_type', $listingType);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('neighborhood', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $propertyTypes = PropertyType::orderBy('name')->get();

        return view('properties.index', [
            'properties' => $properties,
            'propertyTypes' => $propertyTypes,
            'filters' => [
                'type' => $typeSlug,
                'listing_type' => $listingType,
                'q' => $search,
            ],
        ]);
    }
}
