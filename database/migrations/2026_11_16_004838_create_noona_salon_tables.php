<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Penyesuaian tabel users (tambah kolom role & no_hp)
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_hp', 20)->nullable()->after('email');
            $table->enum('role', ['admin', 'pelanggan'])->default('pelanggan')->after('password');
        });

        Schema::create('kategori_layanan', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori', 50);
            $table->timestamps();
        });

        Schema::create('layanan', function (Blueprint $table) {
            $table->increments('id_layanan');
            $table->unsignedInteger('id_kategori');
            $table->string('nama_layanan', 100);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 10, 2);
            $table->integer('durasi'); // dalam menit
            $table->string('foto')->nullable();
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori_layanan')->onDelete('cascade');
        });

        Schema::create('stylist', function (Blueprint $table) {
            $table->increments('id_stylist');
            $table->string('nama_stylist', 100);
            $table->string('spesialisasi', 100);
            $table->string('no_hp', 20);
            $table->enum('status_kerja', ['Tersedia', 'Cuti'])->default('Tersedia');
            $table->timestamps();
        });

        Schema::create('reservasi', function (Blueprint $table) {
            $table->increments('id_reservasi');
            $table->string('kode_reservasi', 20)->unique();
            $table->unsignedBigInteger('id_user');
            $table->unsignedInteger('id_layanan');
            $table->unsignedInteger('id_stylist');
            $table->date('tanggal_reservasi');
            $table->time('jam_reservasi');
            $table->decimal('total_harga', 10, 2);
            $table->enum('status_reservasi', ['Pending', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'])->default('Pending');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_layanan')->references('id_layanan')->on('layanan');
            $table->foreign('id_stylist')->references('id_stylist')->on('stylist');
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_reservasi');
            $table->decimal('total_bayar', 10, 2);
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status_pembayaran', ['Menunggu Verifikasi', 'Lunas', 'Ditolak'])->default('Menunggu Verifikasi');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();

            $table->foreign('id_reservasi')->references('id_reservasi')->on('reservasi')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('reservasi');
        Schema::dropIfExists('stylist');
        Schema::dropIfExists('layanan');
        Schema::dropIfExists('kategori_layanan');
    }
};
