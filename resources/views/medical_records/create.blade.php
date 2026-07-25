@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Catat Penanganan Medis</h2>

    <form action="{{ route('medical-records.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Pasien</label>
            <select name="patient_id" class="w-full border rounded-lg p-2 focus:outline-blue-500" required>
                <option value="">-- Pilih Pasien --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}">{{ $patient->nik }} - {{ $patient->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Dokter Penanggung Jawab</label>
            <select name="doctor_id" class="w-full border rounded-lg p-2 focus:outline-blue-500" required>
                <option value="">-- Pilih Dokter --</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}">{{ $doctor->name }} (Sp. {{ $doctor->specialization }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Tanggal Tindakan</label>
            <input type="date" name="treatment_date" value="{{ date('Y-m-d') }}" class="w-full border rounded-lg p-2 focus:outline-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Keluhan / Gejala</label>
            <textarea name="symptoms" rows="2" class="w-full border rounded-lg p-2 focus:outline-blue-500" required></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Diagnosis</label>
            <textarea name="diagnosis" rows="2" class="w-full border rounded-lg p-2 focus:outline-blue-500" required></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Tindakan Medis / Penanganan</label>
            <textarea name="treatment" rows="3" class="w-full border rounded-lg p-2 focus:outline-blue-500" required></textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-2">Resep Obat (Opsional)</label>
            <textarea name="prescription" rows="2" class="w-full border rounded-lg p-2 focus:outline-blue-500"></textarea>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('medical-records.index') }}" class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Simpan Data</button>
        </div>
    </form>
</div>
@endsection