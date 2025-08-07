<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supheli_kayitlar', function (Blueprint $table) {
            $table->id(); // Otomatik ID
            $table->unsignedBigInteger('kullanici_id'); // Kullanıcıya referans

            $table->string('ad');
            $table->string('soyad');
            $table->string('mail');
            $table->string('ip')->nullable();
            $table->string('ulke')->nullable();
            $table->string('sehir')->nullable();

            $table->text('neden_supheli')->nullable(); // Hangi kurala takıldı (örn: "Ülke dışı", "temp mail")
            $table->enum('durum', ['beklemede', 'kabul', 'red'])->default('beklemede');

            $table->timestamps();

            // Foreign Key (opsiyonel ama önerilir)
            $table->foreign('kullanici_id')->references('kullanici_id')->on('kullanici')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supheli_kayitlar');
    }
};
