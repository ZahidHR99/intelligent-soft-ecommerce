<aside id="sidebar" class="sidebar-transition fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 transform -translate-x-full lg:translate-x-0 lg:static lg:block">
    <div class="h-full flex flex-col p-4">
        <div class="flex items-center gap-3 px-2 mb-8">
            <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
                <i class="fas fa-cube text-xl"></i>
            </div>
            <div>
                <h1 class="text-white font-bold leading-none">Intelligent</h1>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1">Soft Admin</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1">
            <a href="#" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-xl shadow-md shadow-blue-600/20">
                <i class="fas fa-th-large w-5"></i> Dashboard
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-xl transition">
                <i class="fas fa-users w-5"></i> Students
            </a>
            <div class="relative">
                <button onclick="toggleDropdown('projects-dropdown', 'projects-arrow')"
                        class="w-full flex items-center justify-between px-4 py-3 hover:bg-slate-800 rounded-lg transition group">
                    <div class="flex items-center">
                        <i class="fa-solid fa-layer-group w-5 mr-3"></i>
                        <span>Projects</span>
                    </div>
                    <i id="projects-arrow" class="fa-solid fa-chevron-right text-xs transition-transform duration-200"></i>
                </button>

                <div id="projects-dropdown" class="hidden overflow-hidden bg-slate-800/50 rounded-lg mt-1 ml-4 border-l border-slate-700">
                    <a href="#" class="block px-4 py-2 text-sm hover:text-white hover:bg-slate-700 transition">Active Projects</a>
                    <a href="#" class="block px-4 py-2 text-sm hover:text-white hover:bg-slate-700 transition">Completed</a>
                    <a href="#" class="block px-4 py-2 text-sm hover:text-white hover:bg-slate-700 transition">Project Settings</a>
                </div>
            </div>
            <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-xl transition">
                <i class="fas fa-chalkboard-teacher w-5"></i> Teachers
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-xl transition">
                <i class="fas fa-book w-5"></i> Courses
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-xl transition">
                <i class="fas fa-wallet w-5"></i> Payments
            </a>
            <div class="pt-4 pb-2 px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Support</div>
            <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-xl transition">
                <i class="fas fa-cog w-5"></i> Settings
            </a>
        </nav>

        <div class="mt-auto p-4 bg-slate-800/50 rounded-2xl flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name=Zahid+HR&background=3b82f6&color=fff" class="w-10 h-10 rounded-lg" alt="User">
            <div class="overflow-hidden">
                <p class="text-xs font-bold text-white truncate">Zahid Hasan</p>
                <p class="text-[10px] text-slate-500">Super Admin</p>
            </div>
            <a href="#" class="ml-auto text-slate-500 hover:text-red-400"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
</aside>
