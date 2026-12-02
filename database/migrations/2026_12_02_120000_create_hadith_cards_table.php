<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hadith_cards', function (Blueprint $table) {
            $table->id();
            $table->string('hadith_title');
            $table->string('collection');
            $table->string('grade_name');
            $table->date('studied_on')->nullable();
            $table->string('number_ref');
            $table->boolean('memorized')->default(false);
            $table->text('lesson')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hadith_cards');
    }
};
