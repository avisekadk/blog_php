<nav class="bg-white border-b border-slate-200 p-4 flex justify-between items-center sticky top-0 z-10">
    <button id="menu-btn" class="text-slate-600 md:hidden">
    </button>
    
    <div class="w-full text-center md:text-left">
        <h2 class="text-lg font-semibold text-slate-700">How you doing, <?php echo $_SESSION['name']; ?> 👋</h2>
    </div>
</nav>

<script>
    const menuBtn = document.getElementById('menu-btn');
    const sidebar = document.getElementById('sidebar');
    if (menuBtn) {
        menuBtn.addEventListener('click', () => {
            if(sidebar) sidebar.classList.toggle('hidden');
        });
    }
</script>