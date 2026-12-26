<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'postal_code')) {
                $table->string('postal_code', 10)->nullable()->after('address');
            }
            if (! Schema::hasColumn('orders', 'plaque')) {
                $table->string('plaque', 20)->nullable()->after('postal_code');
            }
            if (! Schema::hasColumn('orders', 'shipping_method')) {
                $table->string('shipping_method', 30)->nullable()->after('plaque');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['postal_code', 'plaque', 'shipping_method']);
        });
    }
};
