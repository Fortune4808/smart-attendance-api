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
        Schema::create('school', function (Blueprint $table) {
            $table->string('schoolId')->primary();
            $table->string('schoolName');
            $table->string('schoolAddress');
            $table->string('schoolEmailAddress')->unique();
            $table->string('schoolMobileNo', 100)->unique();
            $table->unsignedBigInteger('statusId');
            $table->foreign('statusId')->references('id')->on('setup_status')->onDelete('cascade');
            $table->string('createdBy');
            $table->string('updatedBy');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school');
    }
};
