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
        Schema::table('users', function (Blueprint $table) {
            $table->string("image")->nullable();
            $table->string("pdf")->nullable();
            $table->string("phone")->nullable();
            $table->string("training_plan")->nullable();
            $table->string("trainer")->nullable();
            $table->string("package_type")->nullable()->default("basic");
            $table->date("memebership_plan_expires")->nullable();
            $table->string("role")->default("user");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
