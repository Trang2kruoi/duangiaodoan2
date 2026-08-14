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
        Schema::table('Categories', function (Blueprint $table) {
            $table->unsignedBigInteger('ParentId')->nullable()->after('Id');
            
            // Optional: Foreign key constraint (if needed, but for simple DB SQLite sometimes it fails if not configured right. Let's just add the column)
            // $table->foreign('ParentId')->references('Id')->on('Categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Categories', function (Blueprint $table) {
            $table->dropColumn('ParentId');
        });
    }
};
