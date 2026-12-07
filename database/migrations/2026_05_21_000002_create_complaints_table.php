<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('complaint_number')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->enum('type', [
                'Online Fraud',
                'Identity Theft',
                'Romance Scam',
                'Investment Scam',
                'Phishing',
                'Cyberbullying',
                'Hacking',
                'Data Breach',
                'Other',
            ]);
            $table->text('description');
            $table->decimal('amount_lost', 15, 2)->nullable();
            $table->string('suspect_name')->nullable();
            $table->string('suspect_email')->nullable();
            $table->string('suspect_phone')->nullable();
            $table->enum('status', [
                'Submitted',
                'Under Review',
                'Assigned',
                'Investigating',
                'Resolved',
                'Closed',
            ])->default('Submitted');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
