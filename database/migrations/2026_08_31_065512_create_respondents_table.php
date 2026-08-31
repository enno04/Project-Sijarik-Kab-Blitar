<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('respondents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('dob');
            $table->string('gender')->comment('Laki-laki / Perempuan');
            $table->foreignId('district_id')->constrained();
            $table->foreignId('village_id')->constrained();
            $table->string('education_status'); // Bersekolah, Putus Sekolah, Belum pernah bersekolah
            
            // Kolom Dinamis Pendidikan
            $table->string('education_type')->nullable(); // Formal, Kesetaraan
            $table->string('formal_level')->nullable(); // SD/MI, SMP/MTs, SMA/SMK/MA
            $table->string('school_name')->nullable();
            $table->string('non_formal_level')->nullable(); // Paket A, Paket B, Paket C
            
            $table->string('reason_never_school')->nullable();
            
            $table->string('last_level')->nullable(); // PAUD, SD/MI, SMP/MTs, dll
            $table->string('last_grade')->nullable(); // Kelas 1, Kelas 7, dll
            $table->text('reason_dropout')->nullable();

            $table->string('session_hash')->nullable()->unique(); // Untuk mencegah isi 2x (Kombinasi nama+tgl lahir / session)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respondents');
    }
};
