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
        Schema::create('events', function (Blueprint $table) {
            $table->id('event_id');
            $table->string('event_title');
            $table->text('event_description')->nullable();
            $table->string('event_type');
            $table->string('event_category');
            $table->enum('event_status', [
                'draft',
                'pending_approval',
                'approved',
                'open_for_voting',
                'closed',
                'archived'
            ])->default('draft');
            $table->date('start_date');
            $table->date('end_date');
            $table->dateTime('voting_start_time');
            $table->dateTime('voting_end_time');
            $table->boolean('is_active')->default(true);
            $table->boolean('result_published')->default(false);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->foreignId('organization_id')->constrained('organizations');
            $table->timestamps();
        });

        Schema::create('positions', function (Blueprint $table) {
            $table->id('position_id');
            $table->foreignId('event_id')->constrained('events', 'event_id')->onDelete('cascade');
            $table->string('position_name');
            $table->text('position_description')->nullable();
            $table->unsignedInteger('max_vote_allowed')->default(1);
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('candidates', function (Blueprint $table) {
            $table->id('candidate_id');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('event_id')->constrained('events', 'event_id')->onDelete('cascade');
            $table->foreignId('position_id')->constrained('positions', 'position_id')->onDelete('cascade');
            $table->string('candidate_name');
            $table->string('candidate_partylist')->nullable();
            $table->string('candidate_photo')->nullable();
            $table->text('candidate_biography')->nullable();
            $table->text('candidate_platform')->nullable();
            $table->enum('candidate_status', ['pending', 'approved', 'rejected', 'withdrawn', 'disqualified'])->default('pending');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events_positions_candidates_tables');
    }
};
