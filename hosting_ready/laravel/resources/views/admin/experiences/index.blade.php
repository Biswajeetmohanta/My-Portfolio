@extends('admin.layout')

@section('content')
<div class="header">
    <h1>Experience</h1>
    <button class="btn btn-primary" onclick="openModal('add')">
        <i class="fas fa-plus"></i> Add Experience
    </button>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Role & Company</th>
                <th>Duration</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($experiences as $experience)
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; border-radius: 8px; background: var(--glass); display: flex; align-items: center; justify-content: center; border: 1px solid var(--border);">
                            <i class="fas fa-briefcase" style="font-size: 1.1rem; color: var(--accent);"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: #fff;">{{ $experience->role }}</div>
                            <small style="color: var(--text-muted)">{{ $experience->company }}</small>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="font-size: 0.85rem; color: var(--text-muted);">{{ $experience->duration }}</span>
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <button class="btn btn-edit" onclick="openEditModal({{ $experience }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.experiences.delete', $experience->id) }}" method="POST" onsubmit="return confirm('Delete this experience?')">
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
<div id="experienceModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle" style="margin-bottom: 2rem; color: #fff;">Add Experience</h2>
        <form id="experienceForm" action="{{ route('admin.experiences.store') }}" method="POST">
            @csrf
            <div id="method-field"></div>
            
            <div class="form-grid" style="margin-bottom: 0;">
                <div class="form-group">
                    <label for="role">Role / Position</label>
                    <input type="text" name="role" id="role" required placeholder="e.g. Senior Developer">
                </div>
                <div class="form-group">
                    <label for="company">Company</label>
                    <input type="text" name="company" id="company" required placeholder="e.g. Google">
                </div>
            </div>

            <div class="form-group">
                <label for="duration">Duration</label>
                <input type="text" name="duration" id="duration" required placeholder="e.g. 2021 - Present">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4" placeholder="Describe your responsibilities..."></textarea>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" class="btn" onclick="closeModal()" style="background: rgba(255,255,255,0.05)">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Experience</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode) {
        const modal = document.getElementById('experienceModal');
        const title = document.getElementById('modalTitle');
        const form = document.getElementById('experienceForm');
        const methodField = document.getElementById('method-field');
        
        modal.style.display = 'flex';
        
        if (mode === 'add') {
            title.innerText = 'Add Experience';
            form.action = "{{ route('admin.experiences.store') }}";
            methodField.innerHTML = '';
            form.reset();
        }
    }

    function openEditModal(exp) {
        const modal = document.getElementById('experienceModal');
        const title = document.getElementById('modalTitle');
        const form = document.getElementById('experienceForm');
        const methodField = document.getElementById('method-field');
        
        modal.style.display = 'flex';
        title.innerText = 'Edit Experience';
        form.action = `{{ url('admin/experiences') }}/${exp.id}`;
        methodField.innerHTML = '@method("PUT")';
        
        document.getElementById('role').value = exp.role;
        document.getElementById('company').value = exp.company;
        document.getElementById('duration').value = exp.duration;
        document.getElementById('description').value = exp.description || '';
    }

    function closeModal() {
        document.getElementById('experienceModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('experienceModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>
@endsection
