    </main>
    
    <!-- Footer -->
    <footer class="no-print border-t border-violet-900/20 px-6 py-4">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2">
            <p class="text-xs text-violet-400/30">&copy; <?= date('Y') ?> Inventaris Pro. All rights reserved.</p>
            <p class="text-xs text-violet-400/30">v1.0.0</p>
        </div>
    </footer>
</div><!-- end main wrapper -->
</div><!-- end flex container -->

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/60 backdrop-blur-sm">
    <div class="glass rounded-2xl p-6 max-w-sm w-full mx-4 animate-in">
        <div class="text-center">
            <div class="w-14 h-14 bg-rose-500/15 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-100 mb-2">Konfirmasi Hapus</h3>
            <p class="text-sm text-slate-400 mb-6" id="deleteMessage">Apakah Anda yakin ingin menghapus data ini?</p>
            <div class="flex gap-3" id="deleteActions">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-700/50 hover:bg-slate-600/50 text-slate-300 text-sm font-medium transition-colors">
                    Batal <span class="text-slate-500 text-xs ml-1">(Esc)</span>
                </button>
                <a id="deleteLink" href="#" onclick="handleDelete(event)" class="flex-1 px-4 py-2.5 rounded-xl bg-rose-500/80 hover:bg-rose-500 text-white text-sm font-medium transition-colors text-center">Hapus</a>
            </div>
        </div>
    </div>
</div>

<script>
// Sidebar toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}

// Delete modal
function confirmDelete(url, name) {
    const modal = document.getElementById('deleteModal');
    const message = document.getElementById('deleteMessage');
    const link = document.getElementById('deleteLink');
    
    message.textContent = `Apakah Anda yakin ingin menghapus "${name}"?`;
    link.href = url;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    // Reset button state
    const link = document.getElementById('deleteLink');
    link.innerHTML = 'Hapus';
    link.style.pointerEvents = '';
    link.style.opacity = '';
}

function handleDelete(e) {
    const link = e.currentTarget;
    link.innerHTML = '<svg class="w-4 h-4 animate-spin mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>';
    link.style.pointerEvents = 'none';
    link.style.opacity = '0.7';
    window.location.href = link.href;
    e.preventDefault();
}

// Close modal on outside click
document.getElementById('deleteModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

// Close sidebar on ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeleteModal();
        const sidebar = document.getElementById('sidebar');
        if (!sidebar.classList.contains('-translate-x-full')) {
            toggleSidebar();
        }
    }
});
</script>
</body>
</html>
