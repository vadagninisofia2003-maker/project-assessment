<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the projects table.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {

            // Unique ID for each project.
            $table->id('pid');

            // Project title.
            $table->string('title', 30);

            // Date when the project starts.
            $table->date('start_date');

            // End date can be NULL when the date is not yet known.
            $table->date('end_date')->nullable();

            // Short description of the project.
            $table->string('short_description');

            // Current phase of the project.
            // Only the five specified phases are allowed.
            $table->enum('phase', [
                'design',
                'development',
                'testing',
                'deployment',
                'complete'
            ]);

            // ID of the user who owns the project.
            $table->unsignedBigInteger('uid');

            // Link each project to its owner in the users table.
            $table->foreign('uid')
                ->references('uid')
                ->on('users');

            // Automatically store creation and update timestamps.
            $table->timestamps();
        });
    }


    /**
     * Remove the projects table.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};