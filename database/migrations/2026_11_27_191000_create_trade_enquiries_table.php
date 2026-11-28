<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTradeEnquiriesTable extends Migration
{
    public function up()
    {
        Schema::create('trade_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('contact_name');
            $table->string('company_name')->nullable();
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('business_type');
            $table->string('country')->nullable();
            $table->string('products', 500)->nullable();
            $table->string('expected_volume')->nullable();
            $table->text('message');
            $table->string('status')->default('new');
            $table->timestamps();
        });
    }

    public function down() { Schema::dropIfExists('trade_enquiries'); }
}
