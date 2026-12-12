<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\View\View;
// use Illuminate\Http\Request;

class PropertyShowController extends Controller
{
    public function __invoke(Property $property): View
    {
        abort_unless($property->status === 'available', 404);

        $property->load('propertyType', 'images');

        $relatedProperties = Property::query()
            ->with('propertyType', 'coverImage')
            ->where('status', 'available')
            ->where('property_type_id', $property->property_type_id)
            ->whereKeyNot($property->id)
            ->latest()
            ->limit(3)
            ->get();

        return view('properties.show', [
            'property' => $property,
            'relatedProperties' => $relatedProperties,
        ]);
    }
}
