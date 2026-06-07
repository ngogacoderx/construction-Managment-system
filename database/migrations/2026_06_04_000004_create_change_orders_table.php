<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('change_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->decimal('cost_change', 12, 2)->default(0);
            $table->integer('schedule_impact_days')->default(0);
            $table->string('status')->default('pending');
            $table->string('requested_by')->nullable();
            $table->string('approved_by')->nullable();
            $table->date('request_date');
            $table->date('approval_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('change_orders');
    }
};
