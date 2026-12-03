<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number')->unique();
            $table->enum('type', ['colis', 'conteneur'])->default('colis');
            $table->string('description')->nullable();
            $table->string('shipper_name');
            $table->string('shipper_phone', 20)->nullable();
            $table->string('recipient_name');
            $table->string('recipient_phone', 20)->nullable();
            $table->string('origin');
            $table->string('destination');
            $table->enum('current_status', [
                'prepare',
                'charge',
                'en_route',
                'arrive',
                'livre',
            ])->default('prepare');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
