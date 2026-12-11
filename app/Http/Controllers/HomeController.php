<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Http\Requests\UpdateHomeRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    // Display the private Home management page
    public function index(): Response
    {
        $profile = Profile::findOrFail(1);

        return Inertia::render('admin/Home', [
            'profile' => $profile,
        ]);
    }

    // Update the Home section
    public function update(
        UpdateHomeRequest $request
    ): RedirectResponse
    {
        $profile = Profile::findOrFail(1);

        $data = $request->validated();

        unset($data['profile_image']);

        if ($request->hasFile('profile_image')) {

            $oldImage = $profile->profile_image;

            $data['profile_image'] = $request
                ->file('profile_image')
                ->store('profiles', 'public');
        }

        $profile->update($data);

        if (
            isset($oldImage) &&
            str_starts_with($oldImage, 'profiles/')
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.home')
            ->with('success', 'Home updated successfully.');
    }
}