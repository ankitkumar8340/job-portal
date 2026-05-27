<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. SKILLS TABLE
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->timestamps();
        });

        // 2. USER SKILLS TABLE (Verified skill status)
        Schema::create('user_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('skill_id')->constrained()->onDelete('cascade');
            $table->integer('verified_score')->nullable();
            $table->integer('trust_score')->default(50); // Trust rating (0-100)
            $table->string('cheating_risk')->default('Low'); // Low, Medium, High
            $table->timestamp('verified_until')->nullable();
            $table->timestamp('next_retest_date')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'skill_id']);
        });

        // 3. TESTS TABLE
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('skill_id')->constrained()->onDelete('cascade');
            $table->text('description')->nullable();
            $table->integer('duration_minutes')->default(20);
            $table->integer('passing_score')->default(70);
            $table->timestamps();
        });

        // 4. QUESTIONS TABLE
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained()->onDelete('cascade');
            $table->text('question_text');
            $table->string('option_a');
            $table->string('option_b');
            $table->string('option_c');
            $table->string('option_d');
            $table->char('correct_option', 1); // 'A', 'B', 'C', 'D'
            $table->timestamps();
        });

        // 5. TEST ATTEMPTS TABLE
        Schema::create('test_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('test_id')->constrained()->onDelete('cascade');
            $table->integer('score')->nullable();
            $table->enum('status', ['started', 'completed', 'failed', 'flagged'])->default('started');
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // 6. PROCTORING LOGS TABLE
        Schema::create('proctoring_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_attempt_id')->constrained()->onDelete('cascade');
            $table->enum('event_type', ['tab_switch', 'fullscreen_exit', 'camera_disabled', 'face_not_detected', 'multiple_faces']);
            $table->text('details')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // 7. COMPANY VERIFICATIONS TABLE
        Schema::create('company_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('company_name');
            $table->string('gst_number')->nullable();
            $table->string('website')->nullable();
            $table->string('document_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });

        // 8. FRAUD REPORTS TABLE
        Schema::create('fraud_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // Cheating, Fake Documents, Fake Account
            $table->text('details');
            $table->enum('risk_level', ['Low', 'Medium', 'High'])->default('Low');
            $table->enum('status', ['open', 'resolved', 'dismissed'])->default('open');
            $table->timestamps();
        });

        // 9. BADGES TABLE
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable(); // Lucide icon name
            $table->integer('xp_points')->default(100);
            $table->timestamps();
        });

        // 10. USER BADGES TABLE
        Schema::create('user_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('badge_id')->constrained()->onDelete('cascade');
            $table->timestamp('unlocked_at')->useCurrent();
        });

        // 11. INTERVIEWS TABLE (Simulations and Employer Interviews)
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('applicant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('company_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->timestamp('scheduled_at');
            $table->integer('duration_minutes')->default(30);
            $table->enum('type', ['AI_Mock', 'Technical', 'HR'])->default('Technical');
            $table->string('link')->nullable();
            $table->enum('status', ['scheduled', 'completed', 'cancelled'])->default('scheduled');
            $table->integer('technical_score')->nullable();
            $table->integer('communication_score')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamps();
        });

        // 12. ACTIVITY LOGS TABLE (Profile Timeline Feed)
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('action_text');
            $table->string('type'); // skill_verified, applied_job, badge_earned, verification_status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('interviews');
        Schema::dropIfExists('user_badges');
        Schema::dropIfExists('badges');
        Schema::dropIfExists('fraud_reports');
        Schema::dropIfExists('company_verifications');
        Schema::dropIfExists('proctoring_logs');
        Schema::dropIfExists('test_attempts');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('tests');
        Schema::dropIfExists('user_skills');
        Schema::dropIfExists('skills');
    }
};
