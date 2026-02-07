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
        Schema::table('sales_invoices', function (Blueprint $table) {
            // Make existing created_by nullable
            $table->foreignId('created_by')->nullable()->change();
            
            // Add new created_by_user_id column
            $table->unsignedBigInteger('created_by_user_id')->nullable()->after('notes');
            $table->foreign('created_by_user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->dropForeign(['created_by_user_id']);
            $table->dropColumn('created_by_user_id');
            
            // Revert created_by to not nullable
            $table->foreignId('created_by')->nullable(false)->change();
        });
    }
};