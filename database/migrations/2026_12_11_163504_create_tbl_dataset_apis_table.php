<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_dataset_apis', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedBigInteger('id_opd');
            $table->string('datasets_id', 36)->unique(); // 1 dataset = 1 konfigurasi API
            $table->string('judul');
            $table->enum('sifat_datasets', ['PUBLIK', 'PRIVATE'])->default('PUBLIK');
            $table->unsignedBigInteger('id_sektor')->nullable();
            $table->string('api_token', 100)->nullable();
            $table->string('endpoint_url');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_dataset_apis');
    }
};
