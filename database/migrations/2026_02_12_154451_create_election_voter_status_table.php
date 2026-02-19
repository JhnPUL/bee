<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use app\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('election_voter_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->unsignedBigInteger('election_id');
            $table->foreign('election_id')
                ->references('event_id')
                ->on('events')
                ->onDelete('cascade');

            $table->enum('status', ['eligible', 'voted', 'ineligible', 'disqualified'])->default('eligible');
            $table->timestamp('voted_at')->nullable();
            $table->string('tx_hash')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'election_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('election_voter_status');
    }
};
