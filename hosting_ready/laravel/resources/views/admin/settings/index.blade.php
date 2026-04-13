@extends('admin.layout')

@section('content')
<div class="header">
    <h1>General Settings</h1>
    <span class="date">{{ date('l, d M Y') }}</span>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="grid-2-1" style="align-items: start;">
        <!-- Profile Information -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card">
                <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-user-circle" style="margin-right: 0.5rem; color: var(--primary);"></i> Personal Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ $setting->name }}" placeholder="Your Name">
                    </div>
                    <div class="form-group">
                        <label for="email">Public Email</label>
                        <input type="email" name="email" id="email" value="{{ $setting->email }}" placeholder="contact@example.com">
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="title">Job Title</label>
                        <input type="text" name="title" id="title" value="{{ $setting->title }}" placeholder="e.g. Full-Stack Developer">
                    </div>
                    <div class="form-group">
                        <label for="typing_text">Typing Skills (Hero Section)</label>
                        <input type="text" name="typing_text" id="typing_text" value="{{ $setting->typing_text }}" placeholder="Web Dev, App Dev, etc.">
                        <small style="color: var(--text-muted); font-size: 0.7rem;">Comma-separated values for the hero animation.</small>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" name="phone" id="phone" value="{{ $setting->phone }}" placeholder="+1 234 567 890">
                    </div>
                    <div class="form-group">
                        <label for="address">Location / Address</label>
                        <input type="text" name="address" id="address" value="{{ $setting->address }}" placeholder="City, Country">
                    </div>
                </div>
                <div class="form-group" style="margin-top: 0.5rem;">
                    <label for="about">About Me (Biography)</label>
                    <textarea name="about" id="about" rows="6" placeholder="Write a short bio...">{{ $setting->about }}</textarea>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-share-alt" style="margin-right: 0.5rem; color: var(--primary);"></i> Social Media Links</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fab fa-linkedin" style="color: #0077b5;"></i> LinkedIn URL</label>
                        <input type="url" name="linkedin" value="{{ $setting->linkedin }}" placeholder="https://linkedin.com/in/username">
                    </div>
                    <div class="form-group">
                        <label><i class="fab fa-github" style="color: #333;"></i> GitHub URL</label>
                        <input type="url" name="github" value="{{ $setting->github }}" placeholder="https://github.com/username">
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fab fa-twitter" style="color: #1da1f2;"></i> Twitter URL</label>
                        <input type="url" name="twitter" value="{{ $setting->twitter }}" placeholder="https://twitter.com/username">
                    </div>
                    <div class="form-group">
                        <label><i class="fab fa-facebook" style="color: #1877f2;"></i> Facebook URL</label>
                        <input type="url" name="facebook" value="{{ $setting->facebook }}" placeholder="https://facebook.com/username">
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fab fa-instagram" style="color: #e4405f;"></i> Instagram URL</label>
                    <input type="url" name="instagram" value="{{ $setting->instagram }}" placeholder="https://instagram.com/username">
                </div>
            </div>
        </div>

        <!-- Files & Media -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card">
                <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-image" style="margin-right: 0.5rem; color: var(--primary);"></i> Profile / About Image</h3>
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <div style="width: 120px; height: 120px; border-radius: 50%; border: 3px solid var(--border); margin: 0 auto 1.5rem; overflow: hidden; background: #f9fafb; display: flex; align-items: center; justify-content: center;">
                        @if($setting->about_image)
                            <img src="{{ asset($setting->about_image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fas fa-user-tie" style="font-size: 3rem; color: #cbd5e0;"></i>
                        @endif
                    </div>
                    <input type="file" name="about_image" id="about_image" accept="image/*" style="font-size: 0.8rem;">
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">JPG, PNG or GIF. Max 2MB.</p>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-file-pdf" style="margin-right: 0.5rem; color: var(--primary);"></i> Professional Resume</h3>
                <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px dashed #cbd5e0; text-align: center;">
                    @if($setting->resume_path)
                        <div style="margin-bottom: 1rem; color: var(--primary); font-weight: 600;">
                            <i class="far fa-file-check" style="margin-right: 0.25rem;"></i> Resume Uploaded
                        </div>
                        <a href="{{ asset($setting->resume_path) }}" target="_blank" class="btn" style="background: #fff; border: 1px solid #e2e8f0; color: #334155; padding: 0.5rem 1rem; font-size: 0.8rem;">
                            View Current File
                        </a>
                    @else
                        <div style="margin-bottom: 1rem; color: var(--text-muted);">No resume uploaded</div>
                    @endif
                    <div style="margin-top: 1.5rem;">
                        <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" style="font-size: 0.8rem;">
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">PDF or Word format preferred.</p>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1rem; font-weight: 700; box-shadow: 0 10px 15px -3px var(--primary-glow);">
                <i class="fas fa-save" style="margin-right: 0.5rem;"></i> Update Profile
            </button>
        </div>
    </div>
</form>
@endsection
