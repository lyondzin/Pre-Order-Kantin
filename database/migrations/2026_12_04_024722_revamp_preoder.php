<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('is_cash_verified')->default(false)->after('role');
        });
        // user lama dianggap sudah terverifikasi
        DB::table('users')->whereNull('email_verified_at')->update(['email_verified_at' => now()]);
        DB::table('users')->where(fn ($q) => $q->where('email', 'like', '%@student.pradita.ac.id')
            ->orWhere('email', 'like', '%@pradita.ac.id'))->update(['is_cash_verified' => true]);

        Schema::table('orders', function (Blueprint $t) {
            $t->foreignId('seller_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $t->timestamp('estimated_ready_at')->nullable()->after('total_amount');
        });
        // order lama: seller = pemilik menu pertama
        DB::table('orders')->orderBy('id')->each(function ($o) {
            $sid = DB::table('order_items')->join('menus', 'menus.id', '=', 'order_items.menu_id')
                ->where('order_items.order_id', $o->id)->value('menus.user_id');
            DB::table('orders')->where('id', $o->id)->update(['seller_id' => $sid]);
        });

        Schema::create('email_otps', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('code'); // di-hash
            $t->unsignedTinyInteger('attempts')->default(0);
            $t->timestamp('expires_at');
            $t->timestamp('used_at')->nullable();
            $t->timestamps();
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('method');                    // cash | qris
            $t->string('status')->default('pending'); // unpaid | pending | paid | rejected
            $t->decimal('amount', 10, 2);
            $t->text('rejection_reason')->nullable();
            $t->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });

        Schema::create('payment_proofs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->string('original_name');
            $t->timestamps();
        });

        Schema::create('payment_settings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->unique()->constrained()->cascadeOnDelete(); // null = kantin/admin
            $t->string('qris_path')->nullable();
            $t->timestamps();
        });

        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $t->text('body');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
            $t->index(['order_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('payment_settings');
        Schema::dropIfExists('payment_proofs');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('email_otps');
        Schema::table('orders', function (Blueprint $t) {
            $t->dropForeign(['seller_id']);
            $t->dropColumn(['seller_id', 'estimated_ready_at']);
        });
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_cash_verified'));
    }
};