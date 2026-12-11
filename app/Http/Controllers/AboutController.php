<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Hobby;
use App\Http\Requests\UpdateAboutRequest;
use Inertia\Inertia;

class AboutController extends Controller
{
    public function index()
    {
        return Inertia::render('admin/About', [
            'profile' => Profile::findOrFail(1),
            'hobbies' => Hobby::orderBy('id')->get(),
        ]);
    }

    public function update(UpdateAboutRequest $request)
    {
        $profile = Profile::findOrFail(1);

        $profile->update($request->validated());

        return back()->with(
            'success',
            'About Me updated successfully.'
        );
    }
}