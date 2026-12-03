<aside class="w-64 bg-white border-r border-gray-200 flex flex-col">
    <div class="p-6 border-b border-gray-200">
        <h1 class="text-xl font-bold text-blue-600">Sistem Penilaian Pekerja</h1>
        <p class="text-gray-500 text-sm mt-1">Berbasis Proyek</p>
    </div>
    
    <nav class="flex-1 p-4">
        <ul class="space-y-1">
            <li>
                <a href="{{ route('dashboard') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-th-large w-5"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('departments.index') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('departments.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-building w-5"></i>
                    <span>Departemen</span>
                </a>
            </li>
            <li>
                <a href="{{ route('employees.index') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('employees.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-users w-5"></i>
                    <span>Karyawan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('projects.index') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('projects.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-folder-open w-5"></i>
                    <span>Proyek</span>
                </a>
            </li>
            <li>
                <a href="{{ route('assignments.index') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('assignments.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-clipboard-list w-5"></i>
                    <span>Penugasan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('evaluations.index') }}" 
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('evaluations.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-star w-5"></i>
                    <span>Penilaian</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>
