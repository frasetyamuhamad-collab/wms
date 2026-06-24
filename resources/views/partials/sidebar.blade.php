<div class="sidebar-header">
    <div class="d-flex align-items-center gap-2 mb-4">
        <div class="bg-primary rounded-2 d-grid place-items-center text-white fw-bold"
             style="width:42px;height:42px;">
            W
        </div>

        <div>
            <div class="fw-bold">WMS</div>
            <small class="text-white-50">
                Warehouse Control
            </small>
        </div>
    </div>

    <div class="small text-white-50 mb-2">
        Menu
    </div>
</div>

<div class="sidebar-menu">
    <nav class="nav flex-column gap-1">

        @foreach ($menu as $item)

            @continue(! $user->hasRole($item['roles']))

            <a class="nav-link {{ request()->routeIs($item['route']) ? 'active' : '' }}"
               href="{{ route($item['route']) }}">
                <i data-lucide="{{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>

        @endforeach

    </nav>
</div>