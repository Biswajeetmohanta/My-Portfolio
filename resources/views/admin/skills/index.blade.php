@extends('admin.layout')

@section('content')
<div class="header">
    <h1>Skills</h1>
    <button class="btn btn-primary" onclick="openModal('add')">
        <i class="fas fa-plus"></i> New Skill
    </button>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Skill</th>
                <th>Proficiency</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($skills as $skill)
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; border-radius: 8px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; border: 1px solid var(--border); overflow: hidden;">
                            @if($skill->icon && (str_contains($skill->icon, '/') || str_contains($skill->icon, '.')))
                                <img src="{{ asset($skill->icon) }}" alt="" style="width: 100%; height: 100%; object-fit: contain; padding: 4px;">
                            @else
                                <i class="{{ $skill->icon ?: 'fas fa-code' }}" style="font-size: 1.25rem; color: var(--primary);"></i>
                            @endif
                        </div>
                        <span style="font-weight: 600;">{{ $skill->name }}</span>
                    </div>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 1rem; width: 200px;">
                        <div style="flex: 1; height: 6px; background: #f3f4f6; border-radius: 3px; overflow: hidden; border: 1px solid var(--border);">
                            <div style="width: {{ $skill->proficiency }}%; height: 100%; background: var(--primary);"></div>
                        </div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">{{ $skill->proficiency }}%</span>
                    </div>
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <button class="btn btn-edit" onclick="openEditModal({{ $skill }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.skills.delete', $skill->id) }}" method="POST" onsubmit="return confirm('Delete this skill?')">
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
<div id="skillModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle" style="margin-bottom: 2rem;">New Skill</h2>
        <form id="skillForm" action="{{ route('admin.skills.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="method-field"></div>
            
            <div class="form-group">
                <label for="name">Skill Name</label>
                <input type="text" name="name" id="name" required placeholder="e.g. Laravel">
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0.5rem;">
                <div class="form-group">
                    <label for="icon">Skill Icon (Image)</label>
                    <input type="file" name="icon" id="icon" accept="image/*">
                </div>
                <div class="form-group">
                    <label for="proficiency">Proficiency (%)</label>
                    <input type="number" name="proficiency" id="proficiency" min="0" max="100" required>
                </div>
            </div>

            <div id="current-icon-container" style="display: none; margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Current Icon</label>
                <div id="current-icon-preview" style="width: 48px; height: 48px; border-radius: 8px; border: 1px solid #e5e7eb; display: flex; align-items: center; justify-content: center; overflow: hidden; background: #f9fafb;"></div>
            </div>

            <div style="margin-top: 1.5rem; display: flex; justify-content: flex-end; gap: 0.75rem;">
                <button type="button" class="btn" onclick="closeModal()" style="background: #f3f4f6; color: #374151;">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Skill</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode) {
        const modal = document.getElementById('skillModal');
        const title = document.getElementById('modalTitle');
        const form = document.getElementById('skillForm');
        const methodField = document.getElementById('method-field');
        
        modal.style.display = 'flex';
        
        if (mode === 'add') {
            title.innerText = 'New Skill';
            form.action = "{{ route('admin.skills.store') }}";
            methodField.innerHTML = '';
            form.reset();
            document.getElementById('current-icon-container').style.display = 'none';
        }
    }

    function openEditModal(skill) {
        const modal = document.getElementById('skillModal');
        const title = document.getElementById('modalTitle');
        const form = document.getElementById('skillForm');
        const methodField = document.getElementById('method-field');
        
        modal.style.display = 'flex';
        title.innerText = 'Edit Skill';
        form.action = `{{ url('admin/skills') }}/${skill.id}`;
        methodField.innerHTML = '@method("PUT")';
        
        document.getElementById('name').value = skill.name;
        document.getElementById('proficiency').value = skill.proficiency;
        
        const preview = document.getElementById('current-icon-preview');
        const container = document.getElementById('current-icon-container');
        
        if (skill.icon) {
            container.style.display = 'block';
            if (skill.icon.includes('/') || skill.icon.includes('.')) {
                preview.innerHTML = `<img src="{{ asset('/') }}${skill.icon}" style="width: 100%; height: 100%; object-fit: contain; padding: 4px;">`;
            } else {
                preview.innerHTML = `<i class="${skill.icon}" style="font-size: 1.5rem; color: var(--primary);"></i>`;
            }
        } else {
            container.style.display = 'none';
        }
    }

    function closeModal() {
        document.getElementById('skillModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('skillModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>
@endsection
