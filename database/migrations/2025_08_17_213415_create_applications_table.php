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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('ad_soyad');
            $table->string('email')->unique();
            $table->string('telefon')->nullable();
            $table->string('program');
            $table->text('notlar')->nullable();
            $table->enum('durum', ['Beklemede', 'Onaylandı', 'Reddedildi'])->default('Beklemede');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
