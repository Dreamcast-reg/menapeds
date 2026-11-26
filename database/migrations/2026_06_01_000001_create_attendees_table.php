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
        Schema::create('attendees', function (Blueprint $table) {
            $table->id();
            $table->string('unique_code')->unique()->index();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->index()->nullable();
            $table->string('category_group_id')->nullable()->index();
            $table->string('category_name')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();            $table->tinyInteger('status')->default(0)->index(); // 0 = Draft/Local, 1 = Synced to API
            $table->json('custom_meta')->nullable(); // High flexibility field for dynamic event parameters
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendees');
    }
};
