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
        Schema::create('peta_budaya', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->enum('jenis_lokasi', [
                'rumah_adat',
                'tempat_ibadah',
                'museum',
                'situs_budaya',
                'megalit',
                'tempat_upacara',
                'area_publik',
                'lainnya'
            ]);
            $table->text('deskripsi')->nullable();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->string('alamat')->nullable();
            $table->string('foto')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peta_budaya');
    }
};
