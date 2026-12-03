@extends('layouts.app')

@section('title', 'Buat Penilaian')

@section('content')
<div class="p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Penilaian Baru</h1>
        <p class="text-gray-600">Isi form di bawah untuk membuat penilaian kinerja</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-3xl">
        <form action="{{ route('evaluations.store') }}" method="POST">
            @csrf
            
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Penugasan</label>
                        <select name="assignment_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('assignment_id') border-red-500 @enderror" required>
                            <option value="">Pilih Penugasan</option>
                            @foreach($assignments as $assignment)
                                <option value="{{ $assignment->id }}" {{ old('assignment_id') == $assignment->id ? 'selected' : '' }}>
                                    {{ $assignment->employee->name }} - {{ $assignment->project->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('assignment_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Penilai</label>
                        <select name="evaluator_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('evaluator_id') border-red-500 @enderror" required>
                            <option value="">Pilih Penilai</option>
                            @foreach($evaluators as $evaluator)
                                <option value="{{ $evaluator->id }}" {{ old('evaluator_id') == $evaluator->id ? 'selected' : '' }}>
                                    {{ $evaluator->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('evaluator_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="font-bold text-gray-900 mb-4">Aspek Penilaian (0-100)</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Kualitas Pekerjaan</label>
                            <input
                                type="number"
                                name="quality_score"
                                value="{{ old('quality_score') }}"
                                min="0"
                                max="100"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('quality_score') border-red-500 @enderror"
                                placeholder="0-100"
                                required
                            />
                            @error('quality_score')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Ketepatan Waktu</label>
                            <input
                                type="number"
                                name="timeliness_score"
                                value="{{ old('timeliness_score') }}"
                                min="0"
                                max="100"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('timeliness_score') border-red-500 @enderror"
                                placeholder="0-100"
                                required
                            />
                            @error('timeliness_score')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Keaktifan</label>
                            <input
                                type="number"
                                name="activity_score"
                                value="{{ old('activity_score') }}"
                                min="0"
                                max="100"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('activity_score') border-red-500 @enderror"
                                placeholder="0-100"
                                required
                            />
                            @error('activity_score')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Kontribusi</label>
                            <input
                                type="number"
                                name="contribution_score"
                                value="{{ old('contribution_score') }}"
                                min="0"
                                max="100"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('contribution_score') border-red-500 @enderror"
                                placeholder="0-100"
                                required
                            />
                            @error('contribution_score')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Catatan</label>
                            <textarea
                                name="notes"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('notes') border-red-500 @enderror"
                                placeholder="Catatan tambahan tentang kinerja karyawan"
                                rows="4"
                            >{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Tanggal Penilaian</label>
                            <input
                                type="date"
                                name="evaluation_date"
                                value="{{ old('evaluation_date', date('Y-m-d')) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('evaluation_date') border-red-500 @enderror"
                                required
                            />
                            @error('evaluation_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Status</label>
                            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror" required>
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="submitted" {{ old('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <a href="{{ route('evaluations.index') }}" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-center">
                    Batal
                </a>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
