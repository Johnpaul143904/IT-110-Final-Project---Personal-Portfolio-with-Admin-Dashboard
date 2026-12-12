<?php

namespace App\Http\Controllers;

use App\Models\ContactLink;
use App\Http\Requests\StoreContactLinkRequest;
use App\Http\Requests\UpdateContactLinkRequest;
use Illuminate\Http\RedirectResponse;

class ContactLinkController extends Controller
{
    // CREATE - Add new contact
    public function store(
        StoreContactLinkRequest $request
    ): RedirectResponse
    {
        ContactLink::create($request->validated());

        return back()->with(
            'success',
            'Contact link added successfully.'
        );
    }

    // UPDATE - Edit existing contact
    public function update(
        UpdateContactLinkRequest $request,
        ContactLink $contactLink
    ): RedirectResponse
    {
        $contactLink->update($request->validated());

        return back()->with(
            'success',
            'Contact link updated successfully.'
        );
    }

    // DELETE - Remove contact
    public function destroy(
        ContactLink $contactLink
    ): RedirectResponse
    {
        $contactLink->delete();

        return back()->with(
            'success',
            'Contact link deleted successfully.'
        );
    }
}