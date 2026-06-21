<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_records', function (Blueprint $table) {
            $table->id();
            $table->string('module', 60)->index();
            $table->string('category', 80)->index();
            $table->string('title', 160);
            $table->text('description');
            $table->string('status', 40)->default('open')->index();
            $table->string('location', 160)->nullable()->index();
            $table->string('contact_name', 120)->nullable();
            $table->string('contact_email', 160)->nullable();
            $table->dateTime('starts_at')->nullable()->index();
            $table->dateTime('ends_at')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('security_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_type', 80)->index();
            $table->string('ip_address', 64)->nullable();
            $table->string('device_name', 160)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('user_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recipient_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 40)->default('friend');
            $table->string('status', 40)->default('pending');
            $table->timestamps();
            $table->unique(['requester_id', 'recipient_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_connections');
        Schema::dropIfExists('security_events');
        Schema::dropIfExists('portal_records');
    }
};
