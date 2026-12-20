
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->string('kd_buku', 10)->primary();
            $table->string('judul_buku', 255);
            $table->year('tahun_terbit');

            $table->string('kd_kategori', 10);

            $table->foreign('kd_kategori')
                ->references('kd_kategori')
                ->on('kategori')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
