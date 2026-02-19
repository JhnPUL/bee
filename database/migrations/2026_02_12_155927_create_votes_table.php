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
        Schema::create('votes', function (Blueprint $table) {
            $table->id('vote_id');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('event_id')->constrained('events', 'event_id')->onDelete('cascade');
            $table->foreignId('position_id')->constrained('positions', 'position_id')->onDelete('cascade');
            $table->foreignId('candidate_id')->nullable()
                ->constrained('candidates', 'candidate_id')->onDelete('cascade');
            $table->dateTime('vote_timestamp');
            $table->enum('vote_status', ['pending', 'recorded_on_chain', 'failed_on_chain', 'cancelled'])->default('pending');

            // blockchain metadata
            $table->string('blockchain_txn_hash')->nullable();
            $table->unsignedBigInteger('block_number')->nullable();
            $table->decimal('gas_fee', 18, 8)->nullable();
            $table->enum('transaction_status', ['pending', 'confirmed', 'failed'])->default('pending');
            $table->longText('encrypted_vote_data')->nullable();
            $table->longText('vote_signature')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'event_id', 'position_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
