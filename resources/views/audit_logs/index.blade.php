@extends('layouts.app', ['title' => 'Audit Log'])

@section('content')
<h1 class="h4 mb-3">Audit Log</h1>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Waktu</th><th>User</th><th>Action</th><th>Deskripsi</th><th>Objek</th></tr></thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $log->user?->name ?: 'System' }}</td>
                        <td><span class="badge text-bg-secondary">{{ $log->action }}</span></td>
                        <td>{{ $log->description ?: '-' }}</td>
                        <td>{{ class_basename($log->auditable_type) ?: '-' }} #{{ $log->auditable_id }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada audit log.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $logs->links() }}</div>
</div>
@endsection

