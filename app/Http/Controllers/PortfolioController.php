<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Profile;
use App\Models\Hobby;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\ContactLink;

class PortfolioController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Portfolio', [
            'projects' => Project::latest()->get(),
            'profile' => Profile::findOrFail(1),
            'hobbies' => Hobby::orderBy('id')->get(),
            'skills' => Skill::orderBy('id')->get(),
            'experiences' => Experience::orderBy('id')->get(),
            'contactLinks' => ContactLink::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }
}
