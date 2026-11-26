<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('addon')) {
            Schema::create('addon', function (Blueprint $table) {
                $table->id('id_addon');
                $table->string('nama_addon', 100);
                $table->text('deskripsi')->nullable();
                $table->decimal('harga', 12, 2)->default(0);
                $table->integer('durasi_tambahan')->default(15);
                $table->string('status', 20)->default('aktif');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('stylist')) {
            Schema::create('stylist', function (Blueprint $table) {
                $table->id('id_stylist');
                $table->string('nama_stylist', 100);
                $table->string('spesialisasi', 100)->nullable();
                $table->string('no_hp', 20)->nullable();
                $table->string('email', 100)->nullable();
                $table->string('status_kerja', 20)->default('aktif');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ulasan')) {
            Schema::create('ulasan', function (Blueprint $table) {
                $table->id('id_ulasan');
                $table->unsignedBigInteger('id_user')->nullable();
                $table->unsignedBigInteger('id_reservasi')->nullable();
                $table->integer('rating')->default(5);
                $table->text('komentar')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
        Schema::dropIfExists('stylist');
        Schema::dropIfExists('addon');
    }
};