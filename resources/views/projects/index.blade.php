@extends('layouts.app')

@section('title', 'Manajemen Proyek')

@section('content')
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Manajemen Proyek</h1>
            <p class="text-gray-600">Kelola proyek dan monitor progress</p>
        </div>
        <a href="{{ route('projects.create') }}" class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
            <i class="fas fa-plus"></i>
            Tambah Proyek
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
        <form action="{{ route('projects.index') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input
                        type="text"
                        name="search"
                        placeholder="Cari proyek..."
                        value="{{ request('search') }}"
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                </div>
                
                <select name="status" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="planned" {{ request('status') == 'planned' ? 'selected' : '' }}>Direncanakan</option>
                    <option value="in-progress" {{ request('status') == 'in-progress' ? 'selected' : '' }}>Sedang Berjalan</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Projects Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @forelse($projects as $project)
            @php
                $statusConfig = [
                    'planned' => ['label' => 'Direncanakan', 'color' => 'bg-gray-100 text-gray-700', 'icon' => 'fa-clock'],
                    'in-progress' => ['label' => 'Sedang Berjalan', 'color' => 'bg-blue-100 text-blue-700', 'icon' => 'fa-spinner'],
                    'completed' => ['label' => 'Selesai', 'color' => 'bg-green-100 text-green-700', 'icon' => 'fa-check-circle']
                ];
                $status = $statusConfig[$project->status] ?? $statusConfig['planned'];
            @endphp

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-900 mb-1">{{ $project->name }}</h3>
                        <p class="text-gray-600 text-sm">{{ $project->description }}</p>
                    </div>
                    <div class="flex gap-1 ml-4">
                        <a href="{{ route('projects.edit', $project) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="flex items-center gap-2 mb-4">
                    <span class="text-xs px-3 py-1 rounded-full {{ $status['color'] }} flex items-center gap-1">
                        <i class="fas {{ $status['icon'] }}"></i>
                        {{ $status['label'] }}
                    </span>
                </div>

                <div class="space-y-3 mb-4">
                    <div class="flex items-center gap-2 text-gray-600 text-sm">
                        <i class="fas fa-user"></i>
                        <span>Manager: {{ $project->manager->name }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600 text-sm">
                        <i class="fas fa-calendar"></i>
                        <span>{{ $project->start_date->format('d M Y') }} - {{ $project->end_date->format('d M Y') }}</span>
                    </div>
                </div>

                @if($project->status !== 'planned')
                    <div class="mb-4">
                        <div class="flex items-center justify-between text-sm mb-2">
                            <span class="text-gray-600">Progress</span>
                            <span class="font-semibold text-blue-600">{{ $project->progress }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $project->progress }}%"></div>
                        </div>
                    </div>
                @endif

                <div class="pt-4 border-t border-gray-200 flex items-center justify-between">
                    <span class="text-gray-600 text-sm">Tim: {{ $project->assignments_count }} orang</span>
                    <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:text-blue-700 text-sm">
                        Lihat Detail →
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-2 text-center py-12 text-gray-500">
                Tidak ada data proyek
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $projects->links() }}
    </div>
</div>
@endsection
