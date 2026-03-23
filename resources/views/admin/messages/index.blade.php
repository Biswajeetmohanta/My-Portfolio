@extends('admin.layout')

@section('content')
<div class="header">
    <h1>Messages</h1>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Sender</th>
                <th>Content</th>
                <th>Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($messages as $message)
            <tr style="{{ $message->is_read ? '' : 'background: rgba(99, 102, 241, 0.05);' }}">
                <td>
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        @if(!$message->is_read)
                        <div style="width: 8px; height: 8px; background: var(--primary); border-radius: 50%; box-shadow: 0 0 8px var(--primary-glow);"></div>
                        @endif
                        <div>
                            <div style="font-weight: 600; color: #fff;">{{ $message->name }}</div>
                            <small style="color: var(--text-muted)">{{ $message->email }}</small>
                        </div>
                    </div>
                </td>
                <td>
                    <div style="max-width: 400px; color: var(--text-primary); font-size: 0.9rem;">{{ $message->message }}</div>
                </td>
                <td>
                    <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $message->created_at->diffForHumans() }}</span>
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        @if(!$message->is_read)
                        <form action="{{ route('admin.messages.read', $message->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-edit" title="Mark as Read">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                        @endif
                        <form action="{{ route('admin.messages.delete', $message->id) }}" method="POST" onsubmit="return confirm('Delete this message?')">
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
@endsection
