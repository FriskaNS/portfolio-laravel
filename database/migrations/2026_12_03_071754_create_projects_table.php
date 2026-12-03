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
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title');                      // judul proyek
        $table->text('description')->nullable();      // deskripsi
        $table->string('image')->nullable();          // nama file gambar
        $table->timestamps();                         // created_at & updated_at
    });
}
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
