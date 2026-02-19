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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id('audit_id');
            $table->string('audit_action');
            $table->foreignId('audit_user_id')->constrained('users');
            $table->foreignId('event_id')->nullable()->constrained('events', 'event_id')->nullOnDelete();
            $table->foreignId('candidate_id')->nullable()->constrained('candidates', 'candidate_id')->nullOnDelete();
            $table->timestamp('audit_timestamp');
            $table->text('audit_description')->nullable();
            $table->enum('verification_status', ['not_verified', 'in_review', 'verified'])->default('not_verified');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('verification_hash')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('device_info')->nullable();
            $table->timestamps();
        });

        Schema::create('published_results', function (Blueprint $table) {
            $table->id('result_id');
            $table->foreignId('event_id')->constrained('events', 'event_id')->onDelete('cascade');
            $table->timestamp('publish_date');
            $table->foreignId('published_by')->constrained('users');
            $table->enum('result_status', ['draft', 'published', 'revoked'])->default('draft');
            $table->text('result_summary')->nullable();
            $table->foreignId('winner_candidate_id')->nullable()
                ->constrained('candidates', 'candidate_id')->nullOnDelete();
            $table->string('results_file_path')->nullable();
            $table->string('results_hash')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_and_results_tables');
    }
};
