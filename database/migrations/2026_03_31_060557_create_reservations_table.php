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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
                 $table->foreignId('user_id')->constrained();
                $table->foreignId('branch_id')->constrained();
                $table->foreignId('table_id')->constrained();
                $table->date('res_date');
                $table->time('res_time');
                $table->integer('total_guests');
                $table->string('status')->default('confirmed');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
