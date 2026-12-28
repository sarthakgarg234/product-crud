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
        Schema::create('product_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('field', 10);                      // stock | price
            $table->decimal('old_value', 12, 2)->nullable();  // naye product par null
            $table->decimal('new_value', 12, 2);
            $table->string('source', 20)->default('edit');    // create | edit | bulk | import
            $table->timestamp('created_at')->useCurrent();

            $table->index(['product_id', 'field', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_histories');
    }
};
