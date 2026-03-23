<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Message;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function loginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        $setting = Setting::first();
        return view('admin.login', compact('setting'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('admin');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $stats = [
            'projects' => Project::count(),
            'skills' => Skill::count(),
            'experiences' => Experience::count(),
            'education' => Education::count(),
            'messages' => Message::count(),
            'unread_messages' => Message::where('is_read', false)->count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    // Projects CRUD
    public function projects()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function storeProject(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url',
            'github_link' => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('assets/images/projects'), $imageName);
            $validated['image_url'] = 'assets/images/projects/'.$imageName;
        }

        Project::create($validated);
        return back()->with('success', 'Project created successfully');
    }

    public function updateProject(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url',
            'github_link' => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('assets/images/projects'), $imageName);
            $validated['image_url'] = 'assets/images/projects/'.$imageName;
        }

        $project->update($validated);
        return back()->with('success', 'Project updated successfully');
    }

    public function deleteProject($id)
    {
        Project::findOrFail($id)->delete();
        return back()->with('success', 'Project deleted successfully');
    }

    // Skills CRUD
    public function skills()
    {
        $skills = Skill::all();
        return view('admin.skills.index', compact('skills'));
    }

    public function storeSkill(Request $request) {
        $validated = $request->validate([
            'name' => 'required', 
            'proficiency' => 'required|numeric|min:0|max:100',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        
        if ($request->hasFile('icon')) {
            $imageName = time().'.'.$request->icon->extension();  
            $request->icon->move(public_path('assets/img/skills'), $imageName);
            $validated['icon'] = 'assets/img/skills/'.$imageName;
        }

        Skill::create($validated);
        return back()->with('success', 'Skill created successfully');
    }

    public function updateSkill(Request $request, $id) {
        $skill = Skill::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required', 
            'proficiency' => 'required|numeric|min:0|max:100',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        if ($request->hasFile('icon')) {
            // Delete old icon if it exists and is a file
            if ($skill->icon && file_exists(public_path($skill->icon))) {
                @unlink(public_path($skill->icon));
            }
            $imageName = time().'.'.$request->icon->extension();  
            $request->icon->move(public_path('assets/img/skills'), $imageName);
            $validated['icon'] = 'assets/img/skills/'.$imageName;
        }

        $skill->update($validated);
        return back()->with('success', 'Skill updated successfully');
    }

    public function deleteSkill($id)
    {
        Skill::findOrFail($id)->delete();
        return back()->with('success', 'Skill deleted successfully');
    }

    // Similar methods for Experience, Education, Messages...
    // I'll implement them concisely.

    public function experiences() {
        $experiences = Experience::latest()->get();
        return view('admin.experiences.index', compact('experiences'));
    }

    public function storeExperience(Request $request) {
        $validated = $request->validate(['role' => 'required', 'company' => 'required', 'duration' => 'required', 'description' => 'nullable']);
        Experience::create($validated);
        return back()->with('success', 'Experience added');
    }

    public function updateExperience(Request $request, $id) {
        $experience = Experience::findOrFail($id);
        $experience->update($request->validate(['role' => 'required', 'company' => 'required', 'duration' => 'required', 'description' => 'nullable']));
        return back()->with('success', 'Experience updated');
    }

    public function deleteExperience($id) {
        Experience::findOrFail($id)->delete();
        return back()->with('success', 'Experience deleted');
    }

    public function education() {
        $educations = Education::latest()->get();
        return view('admin.education.index', compact('educations'));
    }

    public function storeEducation(Request $request) {
        $validated = $request->validate(['degree' => 'required', 'institution' => 'required', 'duration' => 'required', 'description' => 'nullable']);
        Education::create($validated);
        return back()->with('success', 'Education added');
    }

    public function updateEducation(Request $request, $id) {
        $education = Education::findOrFail($id);
        $education->update($request->validate(['degree' => 'required', 'institution' => 'required', 'duration' => 'required', 'description' => 'nullable']));
        return back()->with('success', 'Education updated');
    }

    public function deleteEducation($id) {
        Education::findOrFail($id)->delete();
        return back()->with('success', 'Education deleted');
    }

    public function messages() {
        $messages = Message::latest()->get();
        return view('admin.messages.index', compact('messages'));
    }

    public function markMessageAsRead($id) {
        $message = Message::findOrFail($id);
        $message->update(['is_read' => true]);
        return back()->with('success', 'Message marked as read');
    }

    public function settings() {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function updateSettings(Request $request) {
        $setting = Setting::first();
        $validated = $request->validate([
            'name' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'about' => 'nullable|string',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'github' => 'nullable|url',
            'instagram' => 'nullable|url',
            'title' => 'nullable|string',
            'typing_text' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'about_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('resume')) {
            if ($setting->resume_path && file_exists(public_path($setting->resume_path))) {
                @unlink(public_path($setting->resume_path));
            }
            $fileName = 'resume_'.time().'.'.$request->resume->extension();
            $request->resume->move(public_path('assets/uploads'), $fileName);
            $validated['resume_path'] = 'assets/uploads/'.$fileName;
        }

        if ($request->hasFile('about_image')) {
            if ($setting->about_image && file_exists(public_path($setting->about_image))) {
                @unlink(public_path($setting->about_image));
            }
            $imageName = 'about_'.time().'.'.$request->about_image->extension();
            $request->about_image->move(public_path('assets/uploads'), $imageName);
            $validated['about_image'] = 'assets/uploads/'.$imageName;
        }

        Setting::updateOrCreate(['id' => 1], $validated);
        return back()->with('success', 'Settings updated successfully');
    }
}
