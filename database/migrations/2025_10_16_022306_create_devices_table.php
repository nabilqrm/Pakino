<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDevicesTable extends Migration
{
    public function up()
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('ip')->nullable();
            $table->string('api_token')->nullable(); // jika butuh auth
            $table->string('type')->default('http'); // http/mqtt/other
            $table->json('meta')->nullable();
            $table->timestamps();
        });

    }

    public function down()
    {
        Schema::dropIfExists('devices');
    }
}
