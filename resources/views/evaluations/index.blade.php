@extends('layouts.app')

@section('title', 'Penilaian Kinerja')

@section('content')
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Penilaian Kinerja</h1>
            <p class="text-gray-600">Evaluasi kinerja karyawan pada proyek</p>
        </div>
        <a href="{{ route('evaluations.create') }}" class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
            <i class="fas fa-plus"></i>
            Buat Penilaian
        </a>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
        <form action="{{ route('evaluations.index') }}" method="GET">
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input
                    type="text"
                    name="search"
                    placeholder="Cari penilaian..."
                    value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
            </div>
        </form>
    </div>

    <!-- Evaluations Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @forelse($evaluations as $evaluation)
            @php
                $score = $evaluation->total_score;
                $scoreColor = $score >= 90 ? 'text-green-600' : ($score >= 75 ? 'text-blue-600' : ($score >= 60 ? 'text-yellow-600' : 'text-red-600'));
                $scoreBg = $score >= 90 ? 'bg-green-100' : ($score >= 75 ? 'bg-blue-100' : ($score >= 60 ? 'bg-yellow-100' : 'bg-red-100'));
            @endphp

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-900 mb-1">{{ $evaluation->assignment->employee->name }}</h3>
                        <p class="text-gray-600 text-sm">{{ $evaluation->assignment->project->name }}</p>
                    </div>
                    <div class="px-3 py-1 rounded-full {{ $scoreBg }}">
                        <span class="font-bold {{ $scoreColor }}">{{ number_format($score, 1) }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-gray-600 text-sm mb-1">Kualitas</p>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $evaluation->quality_score }}%"></div>
                            </div>
                            <span class="text-sm font-semibold text-gray-900">{{ $evaluation->quality_score }}</span>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-gray-600 text-sm mb-1">Ketepatan Waktu</p>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $evaluation->timeliness_score }}%"></div>
                            </div>
                            <span class="text-sm font-semibold text-gray-900">{{ $evaluation->timeliness_score }}</span>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-gray-600 text-sm mb-1">Keaktifan</p>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $evaluation->activity_score }}%"></div>
                            </div>
                            <span class="text-sm font-semibold text-gray-900">{{ $evaluation->activity_score }}</span>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-gray-600 text-sm mb-1">Kontribusi</p>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $evaluation->contribution_score }}%"></div>
                            </div>
                            <span class="text-sm font-semibold text-gray-900">{{ $evaluation->contribution_score }}</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 mb-4">
                    <div class="flex items-center gap-2 text-gray-600 text-sm">
                        <i class="fas fa-user"></i>
                        <span>Penilai: {{ $evaluation->evaluator->name }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600 text-sm">
                        <i class="fas fa-calendar"></i>
                        <span>{{ $evaluation->evaluation_date->format('d M Y') }}</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-200 flex items-center justify-between">
                    <a href="{{ route('evaluations.show', $evaluation) }}" class="flex items-center gap-2 text-blue-600 hover:text-blue-700 text-sm">
                        <i class="fas fa-eye"></i>
                        Lihat Detail
                    </a>
                    <a href="{{ route('evaluations.edit', $evaluation) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-2 text-center py-12 text-gray-500">
                Tidak ada data penilaian
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $evaluations->links() }}
    </div>
</div>
@endsection
