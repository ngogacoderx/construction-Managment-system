<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('log_date');
            $table->foreignId('created_by')->constrained('users');
            $table->text('weather_conditions')->nullable();
            $table->integer('workers_on_site')->default(0);
            $table->text('work_description');
            $table->text('equipment_used')->nullable();
            $table->text('materials_received')->nullable();
            $table->text('issues_notes')->nullable();
            $table->text('plans_for_tomorrow')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_logs');
    }
};
