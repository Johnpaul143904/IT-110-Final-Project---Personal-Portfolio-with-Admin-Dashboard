<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\UpdateSkillRequest;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SkillController extends Controller
{
    // READ
    public function index()
    {
        return Inertia::render('admin/Skills', [
            'skills' => Skill::orderBy('id')->get(),
        ]);
    }

    // CREATE
    public function store(StoreSkillRequest $request)
    {
        $path = $request->file('icon')
            ->store('skills', 'public');

        Skill::create([
            'name' => $request->validated('name'),
            'description' => $request->validated('description'),
            'icon' => '/storage/' . $path,
        ]);

        return back()->with(
            'success',
            'Skill added successfully.'
        );
    }

    // UPDATE
    public function update(
        UpdateSkillRequest $request,
        Skill $skill
    ) {
        $data = [
            'name' => $request->validated('name'),
            'description' => $request->validated('description'),
        ];

        $oldIcon = $skill->icon;

        if ($request->hasFile('icon')) {
            $path = $request->file('icon')
                ->store('skills', 'public');

            $data['icon'] = '/storage/' . $path;
        }

        $skill->update($data);

        if ($request->hasFile('icon')) {
            $this->deleteUploadedIcon($oldIcon);
        }

        return back()->with(
            'success',
            'Skill updated successfully.'
        );
    }

    // DELETE
    public function destroy(Skill $skill)
    {
        $icon = $skill->icon;

        $skill->delete();

        $this->deleteUploadedIcon($icon);

        return back()->with(
            'success',
            'Skill deleted successfully.'
        );
    }

    // Remove uploaded icons only
    private function deleteUploadedIcon(string $icon): void
    {
        if (str_starts_with($icon, '/storage/skills/')) {
            $path = substr($icon, strlen('/storage/'));

            Storage::disk('public')->delete($path);
        }
    }
}