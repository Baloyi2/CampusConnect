<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 40)->default('student')->after('password')->index();
            $table->string('student_number', 40)->nullable()->after('role')->unique();
            $table->string('faculty', 120)->nullable()->after('student_number');
            $table->unsignedTinyInteger('year_of_study')->nullable()->after('faculty');
            $table->string('phone', 40)->nullable()->after('year_of_study');
            $table->string('status', 40)->default('active')->after('phone')->index();
            $table->text('bio')->nullable()->after('status');
        });

        Schema::table('portal_records', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('portal_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'student_number',
                'faculty',
                'year_of_study',
                'phone',
                'status',
                'bio',
            ]);
        });
    }
};
