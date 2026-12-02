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
        Schema::table('pengumumans', function (Blueprint $table): void {
            $table->dropForeign(['pengumum_by']);
        });

        Schema::table('pengumumans', function (Blueprint $table): void {
            $table->foreignId('pengumum_by')->nullable()->change();
            $table->foreign('pengumum_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pengumumans', function (Blueprint $table): void {
            $table->dropForeign(['pengumum_by']);
        });

        Schema::table('pengumumans', function (Blueprint $table): void {
            $table->foreignId('pengumum_by')->nullable(false)->change();
            $table->foreign('pengumum_by')
                ->references('id')
                ->on('users');
        });
    }
};
