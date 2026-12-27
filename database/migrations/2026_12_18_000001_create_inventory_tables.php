<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('gudang'));
        Schema::create('supplier', function (Blueprint $t) {
            $t->id(); $t->string('nama'); $t->string('kontak')->nullable();
            $t->unsignedTinyInteger('lead_time')->default(3); $t->timestamps();
        });
        Schema::create('produk', function (Blueprint $t) {
            $t->id(); $t->string('sku')->unique(); $t->string('nama'); $t->string('kategori')->index();
            $t->unsignedInteger('stok')->default(0); $t->unsignedInteger('stok_min')->default(10);
            $t->unsignedInteger('harga_beli'); $t->unsignedInteger('harga_jual');
            $t->date('tgl_expired')->nullable();
            $t->foreignId('supplier_id')->nullable()->constrained('supplier')->nullOnDelete();
            $t->boolean('promo')->default(false); $t->timestamps();
        });
        Schema::create('purchase_order', function (Blueprint $t) {
            $t->id(); $t->string('no_po')->unique();
            $t->foreignId('supplier_id')->constrained('supplier');
            $t->unsignedTinyInteger('status')->default(0);
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); $t->timestamps();
        });
        Schema::create('po_item', function (Blueprint $t) {
            $t->id(); $t->foreignId('purchase_order_id')->constrained('purchase_order')->cascadeOnDelete();
            $t->foreignId('produk_id')->constrained('produk'); $t->unsignedInteger('qty'); $t->timestamps();
        });
        Schema::create('kartu_stok', function (Blueprint $t) {
            $t->id(); $t->foreignId('produk_id')->constrained('produk');
            $t->string('tipe'); $t->string('referensi')->nullable();
            $t->unsignedInteger('qty'); $t->integer('saldo'); $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['kartu_stok', 'po_item', 'purchase_order', 'produk', 'supplier'] as $t) Schema::dropIfExists($t);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
