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
        Schema::create('keystroke_sessions', function (Blueprint $table) {
            // Primary Key berupa String (UUID dari Android)
            $table->string('session_id')->primary();
            
            // Konteks Sesi
            $table->bigInteger('start_timestamp');
            $table->bigInteger('duration_ms');
            $table->string('time_of_day');
            
            // Perilaku Mengetik
            $table->integer('total_keystrokes');
            $table->float('typing_speed_cpm');
            $table->float('backspace_rate');
            
            // Agregasi Hold Time (HT)
            $table->float('ht_mean');
            $table->float('ht_std_dev');
            $table->bigInteger('ht_max');
            $table->bigInteger('ht_min');
            
            // Agregasi Flight Time (FT)
            $table->float('ft_mean');
            $table->float('ft_std_dev');
            
            // Agregasi Kinematik
            $table->float('pfr_mean');
            
            // Timestamps bawaan Laravel (created_at, updated_at) untuk mencatat kapan data masuk ke server
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keystroke_sessions');
    }
};
