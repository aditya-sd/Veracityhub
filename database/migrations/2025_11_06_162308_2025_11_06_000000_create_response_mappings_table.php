<?php
// database/migrations/2025_11_06_000000_create_response_mappings_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('response_mappings', function (Blueprint $table) {
            $table->id();
            // Which response this applies to. Keep it simple & future-proof:
            // e.g., 'data_append' (you can reuse this table for other endpoints later)
            $table->string('endpoint')->index();

            // Output key to produce, supports nested keys like "person.first_name"
            $table->string('key');

            // Path to pull from the context payload (dot-notation).
            // Examples: "phone", "status", "verified_at", "meta.first_name"
            // Literals supported by prefixing with "=" (e.g., "=verified")
            $table->string('source_path');

            // Optional canned transform: null|lower|upper|title|trim|bool|json|date:Y-m-d|concat:literal before|after
            $table->string('transform')->nullable();

            // Cast the final value: null|string|int|float|bool|array|object
            $table->string('cast')->nullable();

            // Default if the source resolves to null (string; store JSON for array/object defaults)
            $table->text('default_value')->nullable();

            // Ordering so you can build nested structures in a predictable way
            $table->unsignedInteger('sort_order')->default(0);

            // Multi-tenant? add nullable org_id/user_id if needed
            // $table->foreignId('org_id')->nullable()->index();

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['endpoint','key','sort_order'], 'resp_map_endpoint_key_order_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('response_mappings');
    }
};
