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
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('is_edited')->default(false)->after('status');
            $table->json('edit_history')->nullable()->after('is_edited');
            $table->string('cancelled_by')->nullable()->after('edit_history');
            $table->dateTime('cancelled_at')->nullable()->after('cancelled_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['is_edited', 'edit_history', 'cancelled_by', 'cancelled_at']);
        });
    }
};
