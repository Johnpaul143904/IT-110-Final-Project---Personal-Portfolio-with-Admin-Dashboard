<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Http\Requests\UpdateContactRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\ContactLink;

class ContactController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Contact', [
            'profile' => Profile::findOrFail(1),

             'contactLinks' => ContactLink::orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function update(
        UpdateContactRequest $request
    ): RedirectResponse
    {
        $profile = Profile::findOrFail(1);

        $profile->update($request->validated());

        return back()->with(
            'success',
            'Contact information updated successfully.'
        );
    }
}