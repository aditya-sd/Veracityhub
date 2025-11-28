<?php
// database/migrations/2025_11_06_000001_create_services_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('group')->nullable();        // e.g., “Public API”, “Internal”
            $t->timestamps();
        });

        Schema::create('service_endpoints', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('method')->default('GET');
            $t->string('url');
            $t->json('headers')->nullable();        // per-endpoint auth if needed
            $t->integer('timeout_ms')->default(3500);
            $t->integer('retries')->default(1);
            $t->integer('expected_status')->default(200);
            $t->string('expect_body_contains')->nullable(); // optional content check
            $t->boolean('enabled')->default(true);
            $t->timestamps();
        });

        Schema::create('health_checks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_endpoint_id')->constrained()->cascadeOnDelete();
            $t->enum('status', ['up','degraded','down']);
            $t->integer('response_ms')->nullable();
            $t->integer('http_code')->nullable();
            $t->text('error')->nullable();
            $t->timestamp('checked_at');
            $t->timestamps();
            $t->index(['service_endpoint_id','checked_at']);
        });

        Schema::create('incidents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->enum('severity', ['minor','major','critical'])->default('major');
            $t->enum('state', ['open','monitoring','resolved'])->default('open');
            $t->text('summary');
            $t->text('latest_note')->nullable();
            $t->timestamp('opened_at');
            $t->timestamp('resolved_at')->nullable();
            $t->timestamps();
            $t->index(['service_id','state']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('incidents');
        Schema::dropIfExists('health_checks');
        Schema::dropIfExists('service_endpoints');
        Schema::dropIfExists('services');
    }
};
