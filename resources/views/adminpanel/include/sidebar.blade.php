<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!-- Brand -->
    <div class="sidebar-brand">
        <a href="{{ url('/dashboard') }}" class="brand-link">
            <img src="{{ asset('adminlte/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                class="brand-image opacity-75 shadow" >

            <span class="brand-text fw-light">
                Student Management
            </span>
        </a>
    </div>

    <!-- Sidebar Search -->
    <div class="sidebar-search" role="search">
        <label for="sidebar-search-input" class="visually-hidden">
            Filter menu
        </label>

        <input type="search" id="sidebar-search-input" class="form-control form-control-sm"
            placeholder="Filter menu..." autocomplete="off" data-lte-toggle="sidebar-search"
            data-lte-target="#navigation" >

        <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
            No matching pages.
        </p>
    </div>

    <!-- Sidebar Menu -->
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview"data-accordion="false"
                id="navigation">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ url('/dashboard') }}" class="nav-link active">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Students -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-people"></i>
                        <p>
                            Students
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('student.page') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Add Students</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('student.list') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>All Students</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('student.trash.page') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Trash Students</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
    