<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::table('produk', fn (Blueprint $t) => $t->string('barcode', 64)->nullable()->unique()); }
    public function down(): void { Schema::table('produk', fn (Blueprint $t) => $t->dropColumn('barcode')); }
};
