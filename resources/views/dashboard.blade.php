@extends('layouts.app')

@section('title', 'Dashboard - Sistem Penilaian Pekerja')

@section('content')
<div class="p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h1>
        <p class="text-gray-600">Ringkasan sistem penilaian kinerja karyawan</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Total Departemen</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['departments'] }}</p>
                </div>
                <div class="bg-blue-500 rounded-lg p-3">
                    <i class="fas fa-building text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Total Karyawan</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['employees'] }}</p>
                </div>
                <div class="bg-green-500 rounded-lg p-3">
                    <i class="fas fa-users text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Proyek Aktif</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['active_projects'] }}</p>
                </div>
                <div class="bg-purple-500 rounded-lg p-3">
                    <i class="fas fa-folder-open text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Penugasan Aktif</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['active_assignments'] }}</p>
                </div>
                <div class="bg-orange-500 rounded-lg p-3">
                    <i class="fas fa-clipboard-list text-white text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Projects -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center gap-2 mb-6">
                <i class="fas fa-chart-line text-blue-600"></i>
                <h2 class="text-xl font-bold text-gray-900">Proyek Terbaru</h2>
            </div>
            
            <div class="space-y-4">
                @forelse($recentProjects as $project)
                    <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $project->name }}</p>
                                <p class="text-gray-500 text-sm">Manager: {{ $project->manager->name }}</p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full {{ $project->status == 'in-progress' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $project->status == 'in-progress' ? 'Berjalan' : ucfirst($project->status) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $project->progress }}%"></div>
                            </div>
                            <span class="text-sm text-gray-600">{{ $project->progress }}%</span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada proyek</p>
                @endforelse
            </div>
        </div>

        <!-- Top Performers -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center gap-2 mb-6">
                <i class="fas fa-trophy text-purple-600"></i>
                <h2 class="text-xl font-bold text-gray-900">Performa Terbaik</h2>
            </div>
            
            <div class="space-y-4">
                @forelse($topPerformers as $performer)
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr($performer->name, 0, 1) }}
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-900">{{ $performer->name }}</p>
                            <p class="text-gray-500 text-sm">{{ $performer->department->name ?? '-' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-blue-600">
                                {{ number_format($performer->assignments_avg_assignments_evaluations_total_score ?? 0, 1) }}
                            </p>
                            <p class="text-gray-500 text-sm">{{ $performer->assignments_count }} proyek</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada data penilaian</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
