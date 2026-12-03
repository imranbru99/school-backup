<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0384_party', function (Blueprint $table) {
            $table->id();
            $table->string('learner_name');
            $table->string('guardian_name');
            $table->unsignedInteger('attendance_pct')->default(0);
            $table->boolean('active_student')->default(false);
            $table->string('priority_band');
            $table->string('channel_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0384_party');
    }
};
