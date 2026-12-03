<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0221_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_code');
            $table->string('client_name');
            $table->date('started_on')->nullable();
            $table->string('location_name');
            $table->dateTime('window_end')->nullable();
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0221_record');
    }
};
