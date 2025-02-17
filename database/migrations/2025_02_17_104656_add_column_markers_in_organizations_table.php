<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnMarkersInOrganizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->string('markers_limit')->default('-1')->nullable()->after('status');
            $table->string('groups_limit')->default('-1')->nullable()->after('plan_id');
            $table->string('storage_limit')->default('-1')->nullable()->after('plan_id');
            $table->string('members_limit')->default('-1')->nullable()->after('plan_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn('markers_limit');
            $table->dropColumn('groups_limit');
            $table->dropColumn('storage_limit');
            $table->dropColumn('members_limit');
        });
    }
}
