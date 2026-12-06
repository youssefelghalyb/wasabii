<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outreach_campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status')->default('draft')->index();
            $table->string('previous_status')->nullable();
            $table->boolean('auto_send')->default(false);
            $table->unsignedSmallInteger('preview_days')->default(30);
            $table->text('status_message')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('outreach_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained('outreach_campaigns')->nullOnDelete();
            $table->string('original_filename');
            $table->string('status')->default('preview'); // preview | confirmed | cancelled
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('valid_rows')->default(0);
            $table->unsignedInteger('invalid_rows')->default(0);
            $table->unsignedInteger('duplicate_rows')->default(0);
            $table->timestamps();
        });

        Schema::create('outreach_import_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('import_id')->constrained('outreach_imports')->cascadeOnDelete();
            $table->unsignedInteger('row_number');
            $table->json('data');
            $table->json('errors')->nullable();
            $table->boolean('is_valid')->default(true);
            $table->boolean('is_duplicate')->default(false);
            $table->string('duplicate_reason')->nullable();
            $table->boolean('selected')->default(true);
            $table->timestamps();
            $table->index(['import_id', 'row_number']);
        });

        Schema::create('outreach_companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('outreach_campaigns')->cascadeOnDelete();
            $table->string('name');
            $table->string('website')->nullable();
            $table->string('domain')->nullable()->index();
            $table->string('industry')->nullable();
            $table->string('country')->nullable();
            $table->text('notes')->nullable();
            $table->string('import_status')->default('completed');
            $table->string('research_status')->default('pending')->index();
            $table->string('landing_status')->default('pending')->index();
            $table->string('email_status')->default('none')->index();
            $table->text('failure_message')->nullable();
            $table->string('failed_stage')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['campaign_id', 'name']);
        });

        Schema::create('outreach_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('outreach_companies')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('email');
            $table->boolean('is_primary')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index('email');
        });

        Schema::create('outreach_company_research', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('outreach_companies')->cascadeOnDelete();
            $table->json('result');
            $table->string('completeness')->default('minimal'); // complete | partial | minimal
            $table->json('sources')->nullable();               // pages analysed / search used
            $table->text('incomplete_reason')->nullable();
            $table->string('ai_provider')->nullable();
            $table->string('ai_model')->nullable();
            $table->timestamps();
            $table->unique('company_id');
        });

        Schema::create('outreach_landing_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('outreach_companies')->cascadeOnDelete();
            $table->json('config');
            $table->string('status')->default('draft');
            $table->string('preview_token', 64)->nullable()->unique();
            $table->timestamp('preview_expires_at')->nullable();
            $table->timestamp('preview_revoked_at')->nullable();
            $table->unsignedInteger('preview_views')->default(0);
            $table->timestamp('first_viewed_at')->nullable();
            $table->timestamp('last_viewed_at')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->string('ai_model')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique('company_id');
        });

        Schema::create('outreach_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('outreach_companies')->cascadeOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('outreach_contacts')->nullOnDelete();
            $table->foreignId('landing_page_id')->nullable()->constrained('outreach_landing_pages')->nullOnDelete();
            $table->string('subject');
            $table->text('body');
            $table->string('status')->default('draft')->index();
            $table->string('intended_recipient');
            $table->string('actual_recipient')->nullable();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->string('send_key', 64)->nullable()->unique(); // idempotency: set once a send is claimed
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->text('failure_message')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique('company_id');
        });

        Schema::create('outreach_email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('email_id')->constrained('outreach_emails')->cascadeOnDelete();
            $table->string('event'); // generated | approved | rejected | send_attempt | sent | failed | blocked
            $table->text('message')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('outreach_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->nullable()->constrained('outreach_campaigns')->cascadeOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('outreach_companies')->cascadeOnDelete();
            $table->string('stage'); // import | research | landing | email | campaign
            $table->string('level')->default('info');
            $table->text('message');
            $table->timestamp('created_at')->useCurrent();
            $table->index(['company_id', 'id']);
        });

        Schema::create('outreach_ai_requests', function (Blueprint $table) {
            $table->id();
            $table->string('provider');
            $table->string('model')->nullable();
            $table->string('purpose')->nullable();
            $table->string('status'); // success | failed | rate_limited | quota_exhausted
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->string('error', 500)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('outreach_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['outreach_settings', 'outreach_ai_requests', 'outreach_logs', 'outreach_email_logs', 'outreach_emails', 'outreach_landing_pages', 'outreach_company_research', 'outreach_contacts', 'outreach_companies', 'outreach_import_rows', 'outreach_imports', 'outreach_campaigns'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
