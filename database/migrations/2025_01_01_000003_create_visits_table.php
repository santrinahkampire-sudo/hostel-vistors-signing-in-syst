<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            // restrictOnDelete: a resident with visit history cannot be deleted by mistake
            $table->foreignId('resident_id')->constrained()->restrictOnDelete();
            $table->string('purpose');
            $table->dateTime('time_in');
            $table->dateTime('time_out')->nullable(); // empty while the visitor is still inside
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
