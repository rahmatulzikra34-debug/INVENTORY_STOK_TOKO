<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('retur_supplier', function (Blueprint $t) {
            $t->id(); $t->string('no_retur')->unique();
            $t->foreignId('supplier_id')->constrained('supplier');
            $t->foreignId('produk_id')->constrained('produk');
            $t->unsignedInteger('qty'); $t->string('alasan');
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('retur_supplier'); }
};
