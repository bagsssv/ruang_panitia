<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('event_time')->nullable()->after('event_date');
            $table->string('event_location')->nullable()->after('event_time');
            $table->text('letter_body')->nullable()->after('event_location');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['event_time', 'event_location', 'letter_body']);
        });
    }
};