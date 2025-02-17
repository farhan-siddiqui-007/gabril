<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnMarkersInUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('markers_limit')->default('-1')->nullable()->after('status');
            $table->string('storage_limit')->default('-1')->nullable()->after('status');
            $table->string('plan_id')->nullable()->after('status');
            $table->string('expires_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('markers_limit');
            $table->dropColumn('storage_limit');
            $table->dropColumn('plan_id');
            $table->dropColumn('expires_at');
        });
    }
}
