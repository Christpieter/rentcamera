<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('code')->unique();
            $t->date('start_date'); $t->date('end_date');
            $t->unsignedBigInteger('total');
            $t->string('status')->default('pending_payment');
            $t->text('qr_url')->nullable(); $t->text('qr_string')->nullable();
            $t->string('midtrans_id')->nullable();
            $t->dateTime('expires_at')->nullable(); $t->dateTime('paid_at')->nullable();
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('equipment_id')->constrained('equipment')->restrictOnDelete();
            $t->unsignedInteger('qty'); $t->unsignedInteger('price');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('order_items'); Schema::dropIfExists('orders'); }
};
