<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('tracking_num');
            $table->string('client');
            $table->string('origin');
            $table->string('destination');
            $table->string('departure')->nullable();
            $table->string('eta')->nullable();
            $table->string('status');
            $table->string('type');
            $table->string('priority');
            $table->string('value');
            $table->string('weight')->nullable();
            $table->string('dimensions')->nullable();
            $table->double('lat')->nullable();
            $table->double('lng')->nullable();
            $table->string('driver')->nullable();
            $table->integer('progress')->default(0);
            $table->string('delay_hours')->nullable();
            $table->string('severity')->nullable();
            $table->string('cause')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('client');
            $table->string('email');
            $table->text('items');
            $table->string('value');
            $table->string('status');
            $table->string('priority');
            $table->string('payment');
            $table->string('date');
            $table->timestamps();
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('type');
            $table->string('model');
            $table->string('status');
            $table->string('driver')->nullable();
            $table->string('location');
            $table->string('mileage');
            $table->integer('fuel');
            $table->integer('util');
            $table->integer('alerts');
            $table->timestamps();
        });

        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('vehicle');
            $table->string('type');
            $table->string('category');
            $table->text('desc');
            $table->string('status');
            $table->string('priority');
            $table->string('provider');
            $table->string('provider_contact');
            $table->string('cost');
            $table->timestamps();
        });

        Schema::create('drivers', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('status');
            $table->double('rating');
            $table->string('vehicle')->nullable();
            $table->string('location');
            $table->string('time');
            $table->integer('deliveries');
            $table->string('ontime');
            $table->timestamps();
        });

        Schema::create('warehouses', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('type');
            $table->string('status');
            $table->string('location');
            $table->string('address');
            $table->string('manager');
            $table->string('capacity_used');
            $table->string('capacity_total');
            $table->double('capacity_pct');
            $table->string('items');
            $table->integer('staff_used');
            $table->integer('staff_total');
            $table->string('efficiency');
            $table->string('accuracy');
            $table->timestamps();
        });

        Schema::create('inventory', function (Blueprint $table) {
            $table->string('sku')->primary();
            $table->string('name');
            $table->string('category');
            $table->string('warehouse');
            $table->integer('qty');
            $table->string('level');
            $table->string('price');
            $table->string('value');
            $table->string('updated');
            $table->timestamps();
        });

        Schema::create('restock_requests', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('item');
            $table->string('warehouse');
            $table->integer('stock');
            $table->string('stock_status');
            $table->integer('qty');
            $table->string('cost');
            $table->string('status');
            $table->string('priority');
            $table->string('date');
            $table->timestamps();
        });

        Schema::create('vendors', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->text('badges'); // json/comma separated text
            $table->string('category');
            $table->string('status');
            $table->double('rating');
            $table->string('contact_name');
            $table->string('contact_email');
            $table->string('location');
            $table->string('expiry');
            $table->timestamps();
        });

        Schema::create('feedbacks', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('client');
            $table->string('contact');
            $table->string('sentiment');
            $table->text('text');
            $table->string('category');
            $table->string('date');
            $table->string('status');
            $table->string('priority');
            $table->integer('rating');
            $table->timestamps();
        });

        Schema::create('tickets', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status');
            $table->string('priority');
            $table->string('category');
            $table->string('title');
            $table->text('text');
            $table->string('user');
            $table->string('date');
            $table->string('assigned')->nullable();
            $table->integer('comments')->default(0);
            $table->integer('attachments')->default(0);
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('title');
            $table->text('text');
            $table->string('status');
            $table->string('priority');
            $table->string('date');
            $table->boolean('unread')->default(true);
            $table->boolean('action_required')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('maintenance_logs');
        Schema::dropIfExists('drivers');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('inventory');
        Schema::dropIfExists('restock_requests');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('feedbacks');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('notifications');
    }
};
