<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sunnah_acts', function (Blueprint $table) {
            $table->id();
            $table->string('sunnah_name');
            $table->date('acted_on')->nullable();
            $table->boolean('kept')->default(false);
            $table->string('hadith_ref');
            $table->unsignedInteger('streak')->default(0);
            $table->string('time_of_day');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sunnah_acts');
    }
};
