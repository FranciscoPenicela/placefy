<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyInquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PropertyInquiryIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $propertyId = $request->integer('property_id');

        $inquiries = PropertyInquiry::query()
            ->with('property')
            ->when($propertyId > 0, fn ($query) => $query->where('property_id', $propertyId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $properties = Property::query()
            ->orderBy('title')
            ->get(['id', 'title']);

        return view('inquiries.index', [
            'inquiries' => $inquiries,
            'properties' => $properties,
            'filters' => [
                'search' => $search,
                'property_id' => $propertyId > 0 ? $propertyId : null,
            ],
        ]);
    }
}