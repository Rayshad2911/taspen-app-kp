<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agenda', function (Blueprint $table) {
            $table->foreignId('tamu_id')->nullable()->after('user_id')->constrained('tamu')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('agenda', function (Blueprint $table) {
            $table->dropForeign(['tamu_id']);
            $table->dropColumn('tamu_id');
        });
    }
};
