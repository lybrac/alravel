<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        // Cek apakah kolom no_hp sudah ada, jika belum maka tambahkan
        if (!Schema::hasColumn('users', 'no_hp')) {
            $table->string('no_hp', 15)->nullable()->after('email');
        }
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('no_hp');
    });
}
};
