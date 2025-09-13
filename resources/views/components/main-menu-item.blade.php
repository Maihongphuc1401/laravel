@if (count($menu_list) > 0)
<ul class="navbar-nav me-auto mb-2 mb-lg-0">
    <li class="nav-item dropdown">
        <a href="{{ url('/'.$menu->link) }}" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
            {{ $menu->name }} <i class="fas fa-caret-down ms-1"></i> {{-- Mũi tên xuống --}}
        </a>
        <ul class="dropdown-menu">
            @foreach ($menu_list as $menu_row)
                <li>
                    <a href="{{ url('/'.$menu_row->link) }}" class="dropdown-item">
                        {{ $menu_row->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </li>
</ul>
@else
<ul class="navbar-nav me-auto mb-2 mb-lg-0">
    <li class="nav-item">
        <a href="{{ url('/'.$menu->link) }}" class="nav-link">{{ $menu->name }}</a>
    </li>
</ul>
@endif
