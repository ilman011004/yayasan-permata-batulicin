<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agenda_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('nama_lengkap');
            $table->text('alamat');
            $table->string('asal');
            $table->enum('kategori_peserta', ['SMP','SMA','Masyarakat Umum']);
            $table->enum('jenis_kelamin', ['L','P']);
            $table->text('alasan');
            $table->enum('pernah_latihan', ['pernah','belum']);
            $table->enum('punya_laptop', ['ya','tidak']);
            $table->string('ktp');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
