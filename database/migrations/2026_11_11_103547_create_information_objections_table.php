<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('information_objections', function (Blueprint $table) {
            $table->id();

            $table->string('tracking_code')->unique();          // contoh: KB-20261111-A3F9K

            $table->string('applicant_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->text('address');

            $table->string('request_code')->nullable();         // nomor registrasi permohonan terkait (bila ada)
            $table->string('reason');                           // alasan keberatan (lihat model)
            $table->longText('details');                        // uraian keberatan

            $table->string('status')->default('submitted');     // submitted | processing | completed | rejected
            $table->text('admin_notes')->nullable();
            $table->string('response_file')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('information_objections');
    }
};