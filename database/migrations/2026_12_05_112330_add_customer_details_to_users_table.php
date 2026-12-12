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
        $existingColumns = Schema::getColumnListing('users');

        Schema::table('users', function (Blueprint $table) use ($existingColumns) {
            if (! in_array('phone', $existingColumns, true)) {
                $table->string('phone', 11)->nullable();
            }

            if (! in_array('company_name', $existingColumns, true)) {
                $table->string('company_name')->nullable();
            }

            if (! in_array('company_address', $existingColumns, true)) {
                $table->string('company_address')->nullable();
            }

            if (! in_array('job_title', $existingColumns, true)) {
                $table->string('job_title')->nullable();
            }

            if (! in_array('address', $existingColumns, true)) {
                $table->string('address')->nullable();
            }

            if (! in_array('city', $existingColumns, true)) {
                $table->string('city')->nullable();
            }

            if (! in_array('country', $existingColumns, true)) {
                $table->string('country', 2)->nullable();
            }

            if (! in_array('timezone', $existingColumns, true)) {
                $table->string('timezone')->nullable();
            }

            if (! in_array('deleted_at', $existingColumns, true)) {
                $table->softDeletes();
            }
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
