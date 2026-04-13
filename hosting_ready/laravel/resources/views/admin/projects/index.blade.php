@extends('admin.layout')

@section('content')
<div class="header">
    <h1>Projects</h1>
    <button class="btn btn-primary" onclick="openModal('add')">
        <i class="fas fa-plus"></i> New Project
    </button>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Project Details</th>
                <th>Links</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        @if($project->image_url)
                        <img src="{{ asset($project->image_url) }}" alt="" style="width: 48px; height: 48px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border);">
                        @endif
                        <div>
                            <div style="font-weight: 600; color: #fff;">{{ $project->title }}</div>
                            <small style="color: var(--text-muted)">{{ \Illuminate\Support\Str::limit($project->description, 60) }}</small>
                        </div>
                    </div>
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        @if($project->link) 
                        <a href="{{ $project->link }}" target="_blank" title="Demo" style="color: var(--accent)"><i class="fas fa-external-link-alt"></i></a> 
                        @endif
                        @if($project->github_link) 
                        <a href="{{ $project->github_link }}" target="_blank" title="GitHub" style="color: var(--text-muted)"><i class="fab fa-github"></i></a> 
                        @endif
                    </div>
                </td>
                <td>{{ $project->created_at->format('M d, Y') }}</td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <button class="btn btn-edit" onclick="openEditModal({{ $project }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.projects.delete', $project->id) }}" method="POST" onsubmit="return confirm('Delete this project?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add/Edit Modal -->
<div id="projectModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle" style="margin-bottom: 2rem; color: #fff;">New Project</h2>
        <form id="projectForm" action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="method-field"></div>
            
            <div class="form-group">
                <label for="title">Project Title</label>
                <input type="text" name="title" id="title" required>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0;">
                <div class="form-group">
                    <label for="image">Project Image</label>
                    <input type="file" name="image" id="image" accept="image/*">
                </div>
                <div class="form-group" id="current-image-container" style="display: none;">
                    <label>Current Image</label>
                    <div id="current-image-preview" style="height: 48px; width: 48px; border-radius: 4px; overflow: hidden; border: 1px solid var(--border);"></div>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4" required></textarea>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0;">
                <div class="form-group">
                    <label for="link">Demo Link</label>
                    <input type="url" name="link" id="link">
                </div>
                <div class="form-group">
                    <label for="github_link">GitHub Link</label>
                    <input type="url" name="github_link" id="github_link">
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" class="btn" onclick="closeModal()" style="background: rgba(255,255,255,0.05)">Cancel</button>
                <button type="submit" class="btn btn-primary" id="submitBtn">Save Project</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode) {
        const modal = document.getElementById('projectModal');
        const title = document.getElementById('modalTitle');
        const form = document.getElementById('projectForm');
        const methodField = document.getElementById('method-field');
        
        modal.style.display = 'flex';
        
        if (mode === 'add') {
            title.innerText = 'New Project';
            form.action = "{{ route('admin.projects.store') }}";
            methodField.innerHTML = '';
            form.reset();
            document.getElementById('current-image-container').style.display = 'none';
        }
    }

    function openEditModal(project) {
        const modal = document.getElementById('projectModal');
        const title = document.getElementById('modalTitle');
        const form = document.getElementById('projectForm');
        const methodField = document.getElementById('method-field');
        
        modal.style.display = 'flex';
        title.innerText = 'Edit Project';
        form.action = `{{ url('admin/projects') }}/${project.id}`;
        methodField.innerHTML = '@method("PUT")';
        
        document.getElementById('title').value = project.title;
        document.getElementById('description').value = project.description;
        document.getElementById('link').value = project.link || '';
        document.getElementById('github_link').value = project.github_link || '';
        
        if (project.image_url) {
            document.getElementById('current-image-container').style.display = 'block';
            document.getElementById('current-image-preview').innerHTML = `<img src="{{ asset('/') }}${project.image_url}" style="width: 100%; height: 100%; object-fit: cover;">`;
        } else {
            document.getElementById('current-image-container').style.display = 'none';
        }
    }

    function closeModal() {
        document.getElementById('projectModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('projectModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

<style>
    .mb-4 { margin-bottom: 2rem !important; }
</style>
@endsection
