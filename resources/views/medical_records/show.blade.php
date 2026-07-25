@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
    <div class="border-b pb-4 mb-4 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Detail Penanganan Medis</h2>
            <p class="text-sm text-gray-500">Tanggal: {{ $medicalRecord->treatment_date }}</p>
        </div>
        <a href="{{ route('medical-records.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-6 bg-gray-50 p-4 rounded-lg">
        <div>
            <h3 class="text-sm font-semibold text-gray-500">Informasi Pasien</h3>
            <p class="font-medium text-gray-800">{{ $medicalRecord->patient->name }}</p>
            <p class="text-sm text-gray-600">NIK: {{ $medicalRecord->patient->nik }}</p>
            <p class="text-sm text-gray-600">Telp: {{ $medicalRecord->patient->phone }}</p>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-gray-500">Dokter Pemeriksa</h3>
            <p class="font-medium text-gray-800">{{ $medicalRecord->doctor->name }}</p>
            <p class="text-sm text-gray-600">Spesialis: {{ $medicalRecord->doctor->specialization }}</p>
        </div>
    </div>

    <div class="space-y-4">
        <div>
            <h4 class="font-semibold text-gray-700">Keluhan / Gejala:</h4>
            <p class="bg-gray-50 p-3 rounded text-gray-800">{{ $medicalRecord->symptoms }}</p>
        </div>

        <div>
            <h4 class="font-semibold text-gray-700">Diagnosis:</h4>
            <p class="bg-gray-50 p-3 rounded text-gray-800">{{ $medicalRecord->diagnosis }}</p>
        </div>

        <div>
            <h4 class="font-semibold text-gray-700">Tindakan / Penanganan:</h4>
            <p class="bg-gray-50 p-3 rounded text-gray-800">{{ $medicalRecord->treatment }}</p>
        </div>

        <div>
            <h4 class="font-semibold text-gray-700">Resep Obat:</h4>
            <p class="bg-gray-50 p-3 rounded text-gray-800">{{ $medicalRecord->prescription ?? 'Tidak ada resep obat.' }}</p>
        </div>
    </div>
</div>
@endsection