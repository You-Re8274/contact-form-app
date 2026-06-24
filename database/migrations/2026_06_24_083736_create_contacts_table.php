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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            // ここから追加
            $table->string('last_name');         // 姓
            $table->string('first_name');        // 名
            $table->tinyInteger('gender');       // 性別（1/2/3 など短い整数なので tinyInteger）
            $table->string('email');             // メールアドレス
            $table->string('tel', 11);           // 電話番号（最大11桁・ハイフンなし文字列）
            $table->string('address');           // 住所
            $table->string('building_name')->nullable(); // 建物名（空っぽでもOKなので nullable）
            $table->string('detail', 120);       // お問い合わせ内容（最大120文字）

            // 外部キー制約：categories テーブルの id と紐付ける
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            // これにより、カテゴリが削除されたら関連する問い合わせも自動削除されます
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
