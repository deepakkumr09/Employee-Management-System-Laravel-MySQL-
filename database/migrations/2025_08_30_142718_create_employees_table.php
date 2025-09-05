<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->date('date_of_birth');
            $table->string('profile_picture')->nullable();
            
            // Permanent Address
            $table->string('permanent_address_line1');
            $table->string('permanent_address_line2')->nullable();
            $table->string('permanent_city');
            $table->string('permanent_state');
            
            // Current Address
            $table->string('current_address_line1');
            $table->string('current_address_line2')->nullable();
            $table->string('current_city');
            $table->string('current_state');
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
};