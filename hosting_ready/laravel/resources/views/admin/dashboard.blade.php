@extends('admin.layout')

@section('content')
<div class="header">
    <h1>Dashboard</h1>
    <div style="color: var(--text-muted); font-weight: 500;">Welcome back, {{ Auth::user()->name }}</div>
</div>

<div class="grid">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h3>Projects</h3>
                <div class="value">{{ $stats['projects'] }}</div>
            </div>
            <div style="background: rgba(99, 102, 241, 0.1); padding: 0.75rem; border-radius: 12px; color: var(--primary);">
                <i class="fas fa-layer-group fa-lg"></i>
            </div>
        </div>
    </div>
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h3>Skills</h3>
                <div class="value">{{ $stats['skills'] }}</div>
            </div>
            <div style="background: rgba(6, 182, 212, 0.1); padding: 0.75rem; border-radius: 12px; color: var(--accent);">
                <i class="fas fa-bolt fa-lg"></i>
            </div>
        </div>
    </div>
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h3>Experience</h3>
                <div class="value">{{ $stats['experiences'] }}</div>
            </div>
            <div style="background: rgba(139, 92, 246, 0.1); padding: 0.75rem; border-radius: 12px; color: var(--secondary);">
                <i class="fas fa-history fa-lg"></i>
            </div>
        </div>
    </div>
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h3>Education</h3>
                <div class="value">{{ $stats['education'] }}</div>
            </div>
            <div style="background: rgba(236, 72, 153, 0.1); padding: 0.75rem; border-radius: 12px; color: #ec4899;">
                <i class="fas fa-university fa-lg"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid-2-1">
    <div class="card" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <h3 style="margin-bottom: 0;">Quick Actions</h3>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ route('admin.projects') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Project</a>
            <a href="{{ route('admin.skills') }}" class="btn btn-edit"><i class="fas fa-tools"></i> Manage Skills</a>
            <a href="{{ route('admin.messages') }}" class="btn btn-edit" style="background: rgba(6, 182, 212, 0.1); color: var(--accent); border-color: rgba(6, 182, 212, 0.2);"><i class="fas fa-envelope"></i> Read Messages</a>
        </div>
    </div>
    <div class="card">
        <h3>System Overview</h3>
        <div style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: var(--text-muted); font-size: 0.9rem;">Unread Messages</span>
                <span style="font-weight: 700; color: {{ $stats['unread_messages'] > 0 ? 'var(--primary)' : '#fff' }};">{{ $stats['unread_messages'] }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: var(--text-muted); font-size: 0.9rem;">Server Status</span>
                <span style="color: #10b981; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;"><div style="width: 8px; height: 8px; background: #10b981; border-radius: 50%;"></div> Active</span>
            </div>
        </div>
    </div>
</div>
@endsection
