<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use App\Models\Hobby;
use App\Models\Experience;
use App\Models\ContactMessage;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [

            'statistics' => [
                'totalProjects' => Project::count(),

                'totalSkills' => Skill::count(),

                'totalHobbies' => Hobby::count(),

                'totalExperiences' => Experience::count(),

                'totalMessages' => ContactMessage::count(),

                'unreadMessages' => ContactMessage::where(
                    'is_read', false
                )->count(),
            ],

            'recentMessages' => ContactMessage::latest()
                ->limit(5)
                ->get([
                    'id',
                    'name',
                    'subject',
                    'is_read',
                    'created_at',
                ]),

        ]);
    }
}