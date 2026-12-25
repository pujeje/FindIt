<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['lost', 'found']);          // lost atau found
            $table->string('name');                            // Nama barang
            $table->string('category');                        // Kategori
            $table->string('campus_region');                   // Region kampus Binus
            $table->string('campus_location');                 // Lokasi spesifik (LKC, Atrium, dll)
            $table->dateTime('reported_at');                   // Tanggal & perkiraan jam
            $table->string('photo_path')->nullable();          // Path foto (boleh kosong)
            $table->text('description');                       // Deskripsi ciri fisik
            $table->boolean('is_deposited')->default(false);   // Checkbox titip pos satpam
            $table->enum('status', ['active', 'resolved'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};