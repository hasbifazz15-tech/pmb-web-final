<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nama_lengkap')->nullable();
            $table->string('nik', 16)->nullable()->unique();
            $table->string('nisn', 10)->nullable()->unique();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('agama')->nullable();
            $table->string('no_hp')->nullable();
            $table->text('alamat')->nullable();
            $table->string('asal_sekolah')->nullable();
            $table->string('pilihan_prodi_1')->nullable();
            $table->string('pilihan_prodi_2')->nullable();
            $table->string('status')->default('draft');
            $table->text('catatan_petugas')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id', 'nama_lengkap', 'nik', 'nisn',
                'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
                'agama', 'no_hp', 'alamat', 'asal_sekolah',
                'pilihan_prodi_1', 'pilihan_prodi_2',
                'status', 'catatan_petugas',
            ]);
        });
    }
};