<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElectricityTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('electricity_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id')->unique()->index(); // transID from request
            $table->unsignedBigInteger('user_id')->nullable()->index(); // User who made the transaction
            $table->string('meter_number')->index();
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending'); // pending, success, failed
            $table->string('receipt_number')->nullable();
            $table->text('token_code')->nullable(); // Electricity token code
            $table->integer('units')->nullable(); // Units purchased
            $table->string('customer_name')->nullable();
            $table->string('customer_account')->nullable();
            $table->text('response_data')->nullable(); // Full response from external API (JSON)
            $table->text('request_data')->nullable(); // Full request data (JSON)
            $table->string('external_reference')->nullable(); // Reference from external API
            $table->string('provider')->nullable(); // Which provider was used (prepaidplus, craftapi, etc.)
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('electricity_transactions');
    }
}

