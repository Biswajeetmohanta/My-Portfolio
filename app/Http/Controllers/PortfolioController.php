<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Education;
use App\Models\Setting;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('created_at', 'desc')->get();
        $skills = Skill::all();
        $experiences = Experience::orderBy('created_at', 'desc')->get();
        $educations = Education::orderBy('created_at', 'desc')->get();
        $setting = Setting::first();
        
        return view('portfolio', compact('projects', 'skills', 'experiences', 'educations', 'setting'));
    }

    public function storeMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        Message::create($validated);

        return response()->json(['success' => 'Message sent successfully!']);
    }
}
