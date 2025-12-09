<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsActiveAndMergedToToContactsTable extends Migration
{
    public function up()
    {
        Schema::table('contacts', function (Blueprint $table) {
            // Add is_active if not exists
            if (!Schema::hasColumn('contacts', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            // Add merged_to if not exists
            if (!Schema::hasColumn('contacts', 'merged_to')) {
                $table->unsignedBigInteger('merged_to')->nullable()->index();
            }
        });
    }

    public function down()
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (Schema::hasColumn('contacts', 'merged_to')) {
                // dropIndex accepts the index name or columns depending on DB driver;
                // drop index safely by column name for Laravel versions that support it
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                // try to drop index if exists (some drivers require index name)
                try {
                    $table->dropIndex(['merged_to']);
                } catch (\Throwable $e) {
                    // ignore if index doesn't exist
                }
                $table->dropColumn('merged_to');
            }
            if (Schema::hasColumn('contacts', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
}