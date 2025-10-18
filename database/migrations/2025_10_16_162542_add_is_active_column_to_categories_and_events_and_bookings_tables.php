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
        Schema::table('categories', function (Blueprint $table) {
           $table->boolean('isActive')->default(true);
        });
        Schema::table('events', function (Blueprint $table) {
           $table->boolean('isActive')->default(true);
        });
        Schema::table('bookings', function (Blueprint $table) {
           $table->boolean('isActive')->default(true);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
          $table->dropColumn('isActive');
        });
         Schema::table('events', function (Blueprint $table) {
          $table->dropColumn('isActive');
        });
         Schema::table('bookings', function (Blueprint $table) {
          $table->dropColumn('isActive');
        });
    }
};
