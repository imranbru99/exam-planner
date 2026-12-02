<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_plans', function (Blueprint $table) {
            $table->id();
            $table->string('exam');
            $table->date('on_date')->nullable();
            $table->text('topics_left')->nullable();
            $table->boolean('calm')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_plans');
    }
};
