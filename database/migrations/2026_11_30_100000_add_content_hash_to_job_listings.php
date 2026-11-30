<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            // a fingerprint of what the boards sent, so the nightly fetch can skip a listing that has not
            // changed instead of rewriting every row. writes are the costliest part of the database allowance
            $table->char('content_hash', 32)->nullable()->after('closes_at');
        });
    }

    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropColumn('content_hash');
        });
    }
};
