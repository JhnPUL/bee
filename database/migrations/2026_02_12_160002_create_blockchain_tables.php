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
        Schema::create('blockchain_configs', function (Blueprint $table) {
            $table->id();
            $table->string('smart_contract_name');
            $table->string('contract_address');
            $table->string('network_name');
            $table->unsignedBigInteger('chain_id');
            $table->string('contract_version');
            $table->string('wallet_label');
            $table->string('wallet_public_key')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('blockchain_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('related_type'); // 'vote', 'event'
            $table->unsignedBigInteger('related_id'); // id of vote or event
            $table->string('contract_address');
            $table->string('function_name');
            $table->string('transaction_hash')->unique();
            $table->unsignedBigInteger('block_number')->nullable();
            $table->decimal('gas_fee', 18, 8)->nullable();
            $table->enum('transaction_status', ['pending', 'confirmed', 'failed'])->default('pending');
            $table->timestamp('transaction_timestamp')->nullable();
            $table->longText('raw_receipt')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blockchain_tables');
    }
};
