@extends('layouts.app', ['title' => 'Pengaturan'])

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Pengaturan Sistem</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Perusahaan</label>
                <input class="form-control" value="{{ config('app.name', 'WMS') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Timezone</label>
                <input class="form-control" value="{{ config('app.timezone') }}">
            </div>
        </div>
    </div>
</div>
@endsection
