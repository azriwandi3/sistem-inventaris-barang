<?php if (!defined('PAGE_TITLE')) define('PAGE_TITLE', 'Sistem Inventaris'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Inventaris Barang — Kelola inventaris dengan mudah dan profesional">
    <title><?= PAGE_TITLE ?> — Inventaris Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        base: {
                            900: '#0c0a1d',
                            800: '#16112f',
                            700: '#1e1740',
                            600: '#2a2154',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #0c0a1d; }
        
        /* Background mesh gradient */
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: 
                radial-gradient(ellipse 600px 400px at 10% 20%, rgba(139, 92, 246, 0.08), transparent),
                radial-gradient(ellipse 500px 500px at 80% 10%, rgba(236, 72, 153, 0.06), transparent),
                radial-gradient(ellipse 600px 300px at 50% 80%, rgba(20, 184, 166, 0.05), transparent);
            pointer-events: none;
            z-index: 0;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #16112f; }
        ::-webkit-scrollbar-thumb { background: #4c3a8a; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #7c3aed; }
        
        /* Glassmorphism */
        .glass { 
            background: rgba(22, 17, 47, 0.75); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(139, 92, 246, 0.12); 
        }
        .glass-card { 
            background: rgba(22, 17, 47, 0.5); 
            backdrop-filter: blur(12px); 
            border: 1px solid rgba(139, 92, 246, 0.1); 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        .glass-card:hover { 
            background: rgba(30, 23, 64, 0.7); 
            border-color: rgba(167, 139, 250, 0.25); 
            transform: translateY(-2px); 
            box-shadow: 0 8px 30px rgba(139, 92, 246, 0.12), 0 4px 10px rgba(0,0,0,0.3); 
        }
        
        /* Animations */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInLeft { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes shimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
        .animate-in { animation: fadeInUp 0.5s ease-out forwards; }
        .animate-slide { animation: slideInLeft 0.4s ease-out forwards; }
        .stagger-1 { animation-delay: 0.1s; opacity: 0; }
        .stagger-2 { animation-delay: 0.2s; opacity: 0; }
        .stagger-3 { animation-delay: 0.3s; opacity: 0; }
        .stagger-4 { animation-delay: 0.4s; opacity: 0; }
        
        /* Table */
        .table-row { transition: all 0.2s ease; }
        .table-row:hover { background: rgba(139, 92, 246, 0.06); }
        
        /* Sidebar */
        .sidebar-link { transition: all 0.2s ease; position: relative; }
        .sidebar-link:hover { background: rgba(139, 92, 246, 0.1); }
        .sidebar-link.active { background: rgba(139, 92, 246, 0.15); color: #c4b5fd; }
        .sidebar-link.active::before { 
            content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); 
            width: 3px; height: 60%; 
            background: linear-gradient(to bottom, #8b5cf6, #ec4899); 
            border-radius: 0 4px 4px 0; 
        }
        
        /* Toast */
        .toast { animation: fadeInUp 0.4s ease-out, fadeOut 0.4s ease-in 3.6s forwards; }
        @keyframes fadeOut { to { opacity: 0; transform: translateY(-10px); } }

        /* Gradient text */
        .gradient-text { 
            background: linear-gradient(135deg, #a78bfa, #f472b6, #fb923c); 
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; 
        }
        
        /* Input focus glow */
        .input-field:focus {
            border-color: rgba(139, 92, 246, 0.5);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }
        
        /* Print styles */
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            body::before { display: none; }
            .print-content { color: #000 !important; }
        }
    </style>
</head>
<body class="min-h-screen text-slate-200 relative">
    
    <!-- Toast Notification -->
    <?php $flash = getFlash(); if ($flash): ?>
    <div id="toast" class="toast fixed top-4 right-4 z-[100] max-w-sm">
        <div class="<?= $flash['type'] === 'success' ? 'bg-emerald-500/15 border-emerald-500/30 text-emerald-400' : ($flash['type'] === 'danger' ? 'bg-rose-500/15 border-rose-500/30 text-rose-400' : 'bg-amber-500/15 border-amber-500/30 text-amber-400') ?> border rounded-xl p-4 shadow-2xl backdrop-blur-xl flex items-center gap-3">
            <?php if ($flash['type'] === 'success'): ?>
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?php elseif ($flash['type'] === 'danger'): ?>
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?php else: ?>
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?php endif; ?>
            <span class="text-sm font-medium"><?= $flash['message'] ?></span>
        </div>
    </div>
    <script>setTimeout(()=>{const t=document.getElementById('toast');if(t)t.remove();},4000);</script>
    <?php endif; ?>

    <div class="flex min-h-screen relative z-10">
