
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('information_requests', function (Blueprint $table) {
            $table->id();

            $table->string('tracking_code')->unique();

            $table->string('applicant_name');
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->text('address')->nullable();

            $table->longText('information_requested');
            $table->text('purpose')->nullable();

            $table->string('delivery_method')->default('email');
            $table->string('status')->default('submitted');

            $table->text('admin_notes')->nullable();
            $table->string('response_file')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('information_requests');
    }
};
