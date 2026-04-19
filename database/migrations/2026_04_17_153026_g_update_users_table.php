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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->unique()->after('email');
            $table->string('fingerprint_id')->unique()->nullable()->after('phone');
            $table->text('address')->nullable()->after('fingerprint_id');
            $table->string('profile_photo')->nullable()->after('address');
            $table->enum('status', ['Active', 'Inactive', 'Expired'])->default('Active')->after('profile_photo');
            $table->enum('role', ['Admin', 'Member'])->default('Member')->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
