<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tickets') && ! Schema::hasColumn('tickets', 'user_id')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tickets') && Schema::hasColumn('tickets', 'user_id')) {
            Schema::table('tickets', function (Blueprint $table) {
                // drop FK if exists
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $fks = array_map(fn($fk) => $fk->getLocalColumns()[0], $sm->listTableForeignKeys('tickets'));
                if (in_array('user_id', $fks ?? [])) {
                    $table->dropForeign(['user_id']);
                }
                $table->dropColumn('user_id');
            });
        }
    }
};
