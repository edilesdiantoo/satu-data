<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_dataset_api_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('dataset_api_id');
            $table->string('datasets_id', 36);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('id_opd')->nullable();
            $table->string('auth_method', 30)->default('user_token'); // session | user_token | dataset_token
            $table->boolean('is_system_call')->default(false); // true = ditarik aplikasi/server, false = browser
            $table->string('ip_address', 45)->nullable();
            $table->string('origin_host')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['dataset_api_id', 'id_opd']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_dataset_api_logs');
    }
};
