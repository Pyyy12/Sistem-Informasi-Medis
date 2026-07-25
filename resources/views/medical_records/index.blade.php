@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Riwayat Penanganan Medis</h2>
    <a href="{{ route('medical-records.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Tambah Penanganan Baru
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b">
                <th class="p-4 font-semibold text-gray-700">Tanggal</th>
                <th class="p-4 font-semibold text-gray-700">Pasien</th>
                <th class="p-4 font-semibold text-gray-700">Dokter</th>
                <th class="p-4 font-semibold text-gray-700">Diagnosis</th>
                <th class="p-4 font-semibold text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4">{{ $record->treatment_date }}</td>
                    <td class="p-4 font-medium">{{ $record->patient->name }}</td>
                    <td class="p-4">{{ $record->doctor->name }} ({{ $record->doctor->specialization }})</td>
                    <td class="p-4">{{ Str::limit($record->diagnosis, 30) }}</td>
                    <td class="p-4">
                        <a href="{{ route('medical-records.show', $record->id) }}" class="text-blue-600 hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">Belum ada data penanganan medis.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection