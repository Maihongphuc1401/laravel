<div class="collapse navbar-collapse" id="navbarCollapse">
    @foreach ($menu_list as $menu_row )
    <x-main-menu-item :menurow="$menu_row" />
    @endforeach
    
    <div class="d-flex">
        <a href="#" class="btn btn-outline-primary me-2">
            <i class="fas fa-heart"></i>
            <span class="badge bg-secondary">0</span>
        </a>
        <a href="#" class="btn btn-outline-primary">
            <i class="fas fa-shopping-cart"></i>
            <span class="badge bg-secondary">0</span>
        </a>
    </div>
</div>