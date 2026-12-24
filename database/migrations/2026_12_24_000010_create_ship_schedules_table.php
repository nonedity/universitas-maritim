<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ship_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maritime_course_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->string('ship_name');
            $table->string('departure_port');
            $table->string('route');
            $table->dateTime('departs_at')->index();
            $table->dateTime('returns_at');
            $table->unsignedInteger('quota');
            $table->string('status')->default('scheduled')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ship_schedules');
    }
};
