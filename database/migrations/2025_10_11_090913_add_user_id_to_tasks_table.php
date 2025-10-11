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
        Schema::table('tasks', function (Blueprint $table) {
            // user_idカラムを追加
            $table->unsignedBigInteger('user_id')->after('id');

            // 外部キー制約（usersテーブルのidと紐づけ）
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // 外部キー制約削除 → カラム削除
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
