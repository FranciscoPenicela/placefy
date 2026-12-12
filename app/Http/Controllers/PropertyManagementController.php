<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PropertyManagementController extends Controller
{
    public function create(): View
    {
        $propertyTypes = PropertyType::orderBy('name')->get();

        return view('properties.create', [
            'propertyTypes' => $propertyTypes,
        ]);
    }

    public function store(StorePropertyRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['title']);

        $property = Property::create($data);
        $this->storeUploadedImages($request, $property);

        return redirect()
            ->route('properties.show', $property)
            ->with('success', 'Imóvel cadastrado com sucesso.');
    }

    public function edit(Property $property): View
    {
        $property->load('images');
        $propertyTypes = PropertyType::orderBy('name')->get();

        return view('properties.edit', [
            'property' => $property,
            'propertyTypes' => $propertyTypes,
        ]);
    }

    public function update(UpdatePropertyRequest $request, Property $property): RedirectResponse
    {
        $property->update($request->validated());
        $this->storeUploadedImages($request, $property);

        return redirect()
            ->route('properties.show', $property)
            ->with('success', 'Imóvel atualizado com sucesso.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $property->load('images');

        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $property->delete();

        return redirect()
            ->route('properties.index')
            ->with('success', 'Imóvel removido com sucesso.');
    }

    public function destroyImage(Property $property, PropertyImage $image): RedirectResponse
    {
        abort_unless($image->property_id === $property->id, 404);

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('success', 'Foto removida com sucesso.');
    }

    private function storeUploadedImages(Request $request, Property $property): void
    {
        if (! $request->hasFile('photos')) {
            return;
        }

        $nextOrder = ((int) $property->images()->max('sort_order')) + 1;

        foreach ($request->file('photos') as $photo) {
            if (! $photo->isValid()) {
                continue;
            }

            $path = $photo->store("properties/{$property->id}", 'public');

            PropertyImage::create([
                'property_id' => $property->id,
                'path' => $path,
                'sort_order' => $nextOrder,
            ]);

            $nextOrder++;
        }
    }

    private function generateUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'imovel';

        $slug = $baseSlug;
        $counter = 2;

        while (Property::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}