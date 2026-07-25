<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Dokter
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialization');
            $table->string('phone');
            $table->timestamps();
        });

        // Tabel Pasien
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->unique();
            $table->string('name');
            $table->enum('gender', ['L', 'P']);
            $table->date('date_of_birth');
            $table->text('address');
            $table->string('phone');
            $table->timestamps();
        });

        // Tabel Penanganan Medis / Rekam Medis
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
            $table->date('treatment_date');
            $table->text('symptoms'); // Keluhan / Gejala
            $table->text('diagnosis'); // Diagnosis Medis
            $table->text('treatment'); // Penanganan / Tindakan
            $table->text('prescription')->nullable(); // Resep Obat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
        Schema::dropIfExists('patients');
        Schema::dropIfExists('doctors');
    }
};