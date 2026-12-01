
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('objections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('request_id')
                ->constrained('information_requests')
                ->cascadeOnDelete();

            $table->string('objection_number')->unique();

            $table->string('applicant_name');
            $table->string('email');
            $table->string('phone', 30)->nullable();

            $table->text('reason');
            $table->longText('description')->nullable();

            $table->string('status')->default('submitted');
            $table->text('admin_response')->nullable();

            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('objections');
    }
};
