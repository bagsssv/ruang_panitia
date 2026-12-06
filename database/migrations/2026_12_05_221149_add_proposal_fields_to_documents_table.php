<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('academic_year')->nullable()->after('title');
            $table->string('event_theme')->nullable()->after('academic_year');
            $table->text('background')->nullable()->after('letter_body');
            $table->text('basis_and_goals')->nullable()->after('background');
            $table->text('participants_concept')->nullable()->after('basis_and_goals');
            $table->text('rundown')->nullable()->after('participants_concept');
        });

        Schema::table('document_items', function (Blueprint $table) {
            $table->string('item_category')->nullable()->after('document_id');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn([
                'academic_year', 'event_theme', 'background',
                'basis_and_goals', 'participants_concept', 'rundown'
            ]);
        });

        Schema::table('document_items', function (Blueprint $table) {
            $table->dropColumn('item_category');
        });
    }
};