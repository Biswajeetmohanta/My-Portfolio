@extends('admin.layout')

@section('content')
<div class="header">
    <h1>Education</h1>
    <button class="btn btn-primary" onclick="openModal('add')">
        <i class="fas fa-plus"></i> Add Education
    </button>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Degree & Institution</th>
                <th>Duration</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($educations as $education)
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; border-radius: 8px; background: var(--glass); display: flex; align-items: center; justify-content: center; border: 1px solid var(--border);">
                            <i class="fas fa-university" style="font-size: 1.1rem; color: var(--secondary);"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: #fff;">{{ $education->degree }}</div>
                            <small style="color: var(--text-muted)">{{ $education->institution }}</small>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="font-size: 0.85rem; color: var(--text-muted);">{{ $education->duration }}</span>
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <button class="btn btn-edit" onclick="openEditModal({{ $education }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.education.delete', $education->id) }}" method="POST" onsubmit="return confirm('Delete this education?')">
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
<div id="educationModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle" style="margin-bottom: 2rem; color: #fff;">Add Education</h2>
        <form id="educationForm" action="{{ route('admin.education.store') }}" method="POST">
            @csrf
            <div id="method-field"></div>
            
            <div class="form-grid" style="margin-bottom: 0;">
                <div class="form-group">
                    <label for="degree">Degree / Qualification</label>
                    <input type="text" name="degree" id="degree" required placeholder="e.g. B.Tech in CS">
                </div>
                <div class="form-group">
                    <label for="institution">Institution</label>
                    <input type="text" name="institution" id="institution" required placeholder="e.g. MIT">
                </div>
            </div>

            <div class="form-group">
                <label for="duration">Duration</label>
                <input type="text" name="duration" id="duration" required placeholder="e.g. 2018 - 2022">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4" placeholder="Briefly describe your studies..."></textarea>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" class="btn" onclick="closeModal()" style="background: rgba(255,255,255,0.05)">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Education</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode) {
        const modal = document.getElementById('educationModal');
        const title = document.getElementById('modalTitle');
        const form = document.getElementById('educationForm');
        const methodField = document.getElementById('method-field');
        
        modal.style.display = 'flex';
        
        if (mode === 'add') {
            title.innerText = 'Add Education';
            form.action = "{{ route('admin.education.store') }}";
            methodField.innerHTML = '';
            form.reset();
        }
    }

    function openEditModal(edu) {
        const modal = document.getElementById('educationModal');
        const title = document.getElementById('modalTitle');
        const form = document.getElementById('educationForm');
        const methodField = document.getElementById('method-field');
        
        modal.style.display = 'flex';
        title.innerText = 'Edit Education';
        form.action = `{{ url('admin/education') }}/${edu.id}`;
        methodField.innerHTML = '@method("PUT")';
        
        document.getElementById('degree').value = edu.degree;
        document.getElementById('institution').value = edu.institution;
        document.getElementById('duration').value = edu.duration;
        document.getElementById('description').value = edu.description || '';
    }

    function closeModal() {
        document.getElementById('educationModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('educationModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>
@endsection
