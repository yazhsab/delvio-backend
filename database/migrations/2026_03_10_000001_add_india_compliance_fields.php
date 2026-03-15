<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // GST and FSSAI for vendors
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('gstin', 15)->nullable()->after('tax')->comment('GST Identification Number');
            $table->string('fssai_license', 14)->nullable()->after('gstin')->comment('FSSAI License Number');
            $table->string('pan_number', 10)->nullable()->after('fssai_license')->comment('PAN Number');
        });

        // PIN code and landmark for delivery addresses
        Schema::table('delivery_addresses', function (Blueprint $table) {
            $table->string('pin_code', 6)->nullable()->comment('Indian PIN Code');
            $table->string('landmark')->nullable()->comment('Nearby Landmark');
        });

        // GST breakdown in orders
        Schema::table('orders', function (Blueprint $table) {
            $table->double('cgst', 8, 2)->default(0)->after('tax')->comment('Central GST');
            $table->double('sgst', 8, 2)->default(0)->after('cgst')->comment('State GST');
            $table->double('igst', 8, 2)->default(0)->after('sgst')->comment('Integrated GST');
            $table->string('gstin')->nullable()->after('igst')->comment('Vendor GSTIN for invoice');
        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['gstin', 'fssai_license', 'pan_number']);
        });
        Schema::table('delivery_addresses', function (Blueprint $table) {
            $table->dropColumn(['pin_code', 'landmark']);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['cgst', 'sgst', 'igst', 'gstin']);
        });
    }
};
