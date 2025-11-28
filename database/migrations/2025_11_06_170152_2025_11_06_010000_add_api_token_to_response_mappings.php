<?php
// database/migrations/2025_11_06_010000_add_api_token_to_response_mappings.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('response_mappings', function (Blueprint $table) {
            // nullable = global mapping when null
            $table->string('api_token_id', 100)->nullable()->after('endpoint')->index();

            // If you have an api_tokens table, add FK (optional; comment out if not applicable)
            // $table->foreign('api_token_id')->references('id')->on('api_tokens')->cascadeOnDelete();

            // Update unique to allow different mappings per token (or global = null)
            $table->dropUnique('resp_map_endpoint_key_order_unique');
            $table->unique(['endpoint','api_token_id','key','sort_order'], 'resp_map_endpoint_token_key_order_unique');
        });
    }

    public function down(): void
    {
        Schema::table('response_mappings', function (Blueprint $table) {
            $table->dropUnique('resp_map_endpoint_token_key_order_unique');
            $table->unique(['endpoint','key','sort_order'], 'resp_map_endpoint_key_order_unique');

            // $table->dropForeign(['api_token_id']);
            $table->dropColumn('api_token_id');
        });
    }
};
