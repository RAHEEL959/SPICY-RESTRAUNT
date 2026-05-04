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
        Schema::create('tables', function (Blueprint $table) {
            $table->engine = 'InnoDB'; // ensure foreign keys work

            $table->id();

            $table->foreignId('branch_id')
                  ->constrained('branches')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            $table->string('table_number'); // e.g. A1, B2

            $table->unsignedInteger('capacity'); // no negative values

            $table->enum('type', ['VIP', 'Regular', 'Outdoor']); // controlled values

            $table->timestamps();

            // prevent duplicate table numbers in same branch
            $table->unique(['branch_id', 'table_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};
