<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Allow projects to have no end date
     * when the end date is not yet known.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {

            // Allow the end_date column to contain NULL.
            $table->date('end_date')->nullable()->change();
        });
    }


    /**
     * Reverse the change and require an end date.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {

            // Make the end_date column required again.
            $table->date('end_date')->nullable(false)->change();
        });
    }
};