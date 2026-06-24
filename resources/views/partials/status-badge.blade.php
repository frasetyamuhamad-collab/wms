@php
    $badge = match ($status) {
        'approved', 'Aman' => 'success',
        'submitted', 'Menipis' => 'warning',
        'rejected', 'Habis' => 'danger',
        default => 'secondary',
    };
@endphp
<span class="badge text-bg-{{ $badge }}">{{ ucfirst($status) }}</span>

