<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyInquiryRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;

class PropertyInquiryController extends Controller
{
    public function __invoke(StorePropertyInquiryRequest $request, Property $property): RedirectResponse
    {
        abort_unless($property->status === 'available', 404);

        $property->inquiries()->create($request->validated());

        return back()->with('success', 'Solicitação de contato/visita enviada com sucesso.');
    }
}
