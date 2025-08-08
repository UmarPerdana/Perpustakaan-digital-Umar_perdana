<!-- resources/views/layouts/sidebar.blade.php -->

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-book"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Perpustakaan</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Kelola Buku -->
    <li class="nav-item {{ request()->routeIs('books.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('books.index') }}">
            <i class="fas fa-fw fa-book"></i>
            <span>Kelola Buku</span>
        </a>
    </li>

    <!-- Peminjaman -->
    <li class="nav-item {{ request()->routeIs('peminjaman.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('peminjaman.index') }}">
            <i class="fas fa-fw fa-book-reader"></i>
            <span>Peminjaman</span>
        </a>
    </li>

    <!-- Review Buku -->
    <li class="nav-item {{ request()->routeIs('reviews.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('reviews.index') }}">
            <i class="fas fa-fw fa-comment-dots"></i>
            <span>Review Buku</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
