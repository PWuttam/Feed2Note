<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('feeds', function (Blueprint $table) {
            // link にユニーク制約を付与（インデックス名を明示）
            $table->unique('link', 'feeds_link_unique');
        });
    }

    public function down(): void
    {
        Schema::table('feeds', function (Blueprint $table) {
            // ユニーク制約を撤回
            $table->dropUnique('feeds_link_unique');
        });
    }
};