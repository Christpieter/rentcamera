<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('user'));
        Schema::create('equipment', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('category');
            $t->unsignedInteger('stock'); $t->unsignedInteger('price_per_day');
            $t->text('description')->nullable(); $t->timestamps();
        });
        Schema::create('rentals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $t->unsignedInteger('qty'); $t->date('start_date'); $t->date('end_date');
            $t->string('status')->default('pending'); // pending|approved|rejected|returned
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('rentals'); Schema::dropIfExists('equipment');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
