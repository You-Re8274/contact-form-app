<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contact_tag', function (Blueprint $table) {
            $table->id();
            // 1. contactsテーブルとの紐付け（削除連動）
            $table->foreignId('contact_id')->constrained()->onDelete('cascade');

            // 2. tagsテーブルとの紐付け（削除連動）
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');

            // 3. 【最重要要件】同じ問い合わせに同じタグが重複登録されないための複合ユニーク制約
            $table->unique(['contact_id', 'tag_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_tag');
    }
};
