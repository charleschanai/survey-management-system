<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->uuid('public_uuid')->nullable()->unique()->after('status');
            $table->boolean('allow_anonymous')->default(false)->after('closed_at');
        });
    }

    public function down(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->dropColumn(['public_uuid', 'allow_anonymous']);
        });
    }
};
