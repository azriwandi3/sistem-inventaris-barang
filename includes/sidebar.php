<?php 
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!-- Sidebar -->
<aside id="sidebar" class="no-print fixed lg:static inset-y-0 left-0 z-50 w-64 bg-[#0e0b22]/95 backdrop-blur-xl border-r border-violet-900/30 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    
    <!-- Logo -->
    <div class="p-5 border-b border-violet-900/30">
        <a href="index.php" class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-violet-500 via-fuchsia-500 to-rose-400 rounded-xl flex items-center justify-center shadow-lg shadow-fuchsia-500/25">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <div>
                <h1 class="text-base font-bold text-slate-50 leading-tight">Inventaris</h1>
                <p class="text-[11px] text-violet-400/60 font-medium tracking-wider uppercase">Management System</p>
            </div>
        </a>
    </div>
    
    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        <p class="text-[10px] font-semibold text-violet-400/50 uppercase tracking-widest px-3 mb-3">Menu Utama</p>
        
        <a href="index.php" id="nav-dashboard" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?= $currentPage === 'index' ? 'active' : 'text-slate-400 hover:text-slate-200' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-2a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z"/></svg>
            Dashboard
        </a>
        
        <a href="barang.php" id="nav-barang" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?= in_array($currentPage, ['barang', 'barang_tambah', 'barang_edit']) ? 'active' : 'text-slate-400 hover:text-slate-200' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            Data Barang
        </a>
        
        <a href="kategori.php" id="nav-kategori" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?= $currentPage === 'kategori' ? 'active' : 'text-slate-400 hover:text-slate-200' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            Kategori
        </a>
        
        <a href="laporan.php" id="nav-laporan" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?= $currentPage === 'laporan' ? 'active' : 'text-slate-400 hover:text-slate-200' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Laporan
        </a>
        
        <?php if (isAdmin()): ?>
        <p class="text-[10px] font-semibold text-violet-400/50 uppercase tracking-widest px-3 mt-6 mb-3">Administrator</p>
        
        <a href="users.php" id="nav-users" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?= $currentPage === 'users' ? 'active' : 'text-slate-400 hover:text-slate-200' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Kelola User
        </a>
        
        <a href="aktivitas.php" id="nav-aktivitas" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium <?= $currentPage === 'aktivitas' ? 'active' : 'text-slate-400 hover:text-slate-200' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Riwayat Aktivitas
        </a>
        <?php endif; ?>
    </nav>
    
    <!-- User Info -->
    <div class="p-4 border-t border-violet-900/30">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-gradient-to-br from-violet-500 to-fuchsia-500 rounded-lg flex items-center justify-center text-white text-sm font-bold shadow-md shadow-violet-500/20">
                <?= strtoupper(substr($_SESSION['nama_lengkap'] ?? 'U', 0, 1)) ?>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-slate-200 truncate"><?= $_SESSION['nama_lengkap'] ?? 'User' ?></p>
                <p class="text-xs text-violet-400/60 capitalize"><?= $_SESSION['user_role'] ?? 'operator' ?></p>
            </div>
            <a href="logout.php" id="btn-logout" class="text-slate-500 hover:text-rose-400 transition-colors" title="Logout">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </a>
        </div>
    </div>
</aside>

<!-- Sidebar Overlay (mobile) -->
<div id="sidebar-overlay" class="no-print fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

<!-- Main Content Wrapper -->
<div class="flex-1 flex flex-col min-h-screen lg:ml-0">
    
    <!-- Top Navbar -->
    <header class="no-print sticky top-0 z-30 bg-[#0c0a1d]/80 backdrop-blur-xl border-b border-violet-900/20">
        <div class="flex items-center justify-between px-4 lg:px-6 h-16">
            <!-- Mobile menu button -->
            <button id="btn-mobile-menu" onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-slate-200 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            
            <!-- Page Title -->
            <div class="hidden lg:block">
                <h2 class="text-lg font-semibold text-slate-100"><?= PAGE_TITLE ?></h2>
            </div>
            
            <!-- Right side -->
            <div class="flex items-center gap-3">
                <span class="text-xs text-slate-500 hidden sm:block"><?= date('l, d F Y') ?></span>
                <div class="w-px h-6 bg-violet-900/30 hidden sm:block"></div>
                <span class="text-xs text-slate-400 hidden sm:block">Halo, <span class="text-violet-400 font-medium"><?= $_SESSION['nama_lengkap'] ?? 'User' ?></span></span>
            </div>
        </div>
    </header>
    
    <!-- Page Content -->
    <main class="flex-1 p-4 lg:p-6">
