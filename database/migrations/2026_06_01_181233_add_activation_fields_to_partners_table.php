<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('partners', function (Blueprint $table) {
        // حيدنا activation_code و is_active حيت ديجا تكرّاو ف الـ database
        $table->text('guard_days')->nullable();
    });
}

public function down()
{
    Schema::table('partners', function (Blueprint $table) {
        $table->dropColumn(['guard_days']);
    });
}
};
