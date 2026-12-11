<?php

namespace App\Http\Controllers;

use App\Models\Hobby;
use App\Http\Requests\StoreHobbyRequest;
use App\Http\Requests\UpdateHobbyRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class HobbyController extends Controller
{
    // ADD HOBBY
    public function store(
        StoreHobbyRequest $request
    ): RedirectResponse
    {
        $path = $request->file('icon')
            ->store('hobbies', 'public');

        Hobby::create([
            'name' => $request->validated()['name'],
            'icon' => '/storage/' . $path,
        ]);

        return back()->with(
            'success',
            'Hobby added successfully.'
        );
    }

    // UPDATE HOBBY
    public function update(
        UpdateHobbyRequest $request,
        Hobby $hobby
    ): RedirectResponse
    {
        $data = [
            'name' => $request->validated()['name'],
        ];

        $oldIcon = $hobby->icon;

        if ($request->hasFile('icon')) {
            $path = $request->file('icon')
                ->store('hobbies', 'public');

            $data['icon'] = '/storage/' . $path;
        }

        $hobby->update($data);

        if ($request->hasFile('icon')) {
            $this->deleteUploadedIcon($oldIcon);
        }

        return back()->with(
            'success',
            'Hobby updated successfully.'
        );
    }

    // DELETE HOBBY
    public function destroy(
        Hobby $hobby
    ): RedirectResponse
    {
        $icon = $hobby->icon;

        $hobby->delete();

        $this->deleteUploadedIcon($icon);

        return back()->with(
            'success',
            'Hobby deleted successfully.'
        );
    }

    // DELETE OLD UPLOADED ICON
    private function deleteUploadedIcon(string $icon): void
    {
        if (str_starts_with($icon, '/storage/hobbies/')) {
            Storage::disk('public')->delete(
                substr($icon, strlen('/storage/'))
            );
        }
    }
}