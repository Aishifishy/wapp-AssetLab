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
        $reservationColumns = [];

        if (Schema::hasColumn('laboratory_reservations', 'form_image_path')) {
            $reservationColumns[] = 'form_image_path';
        }

        if (Schema::hasColumn('laboratory_reservations', 'form_image_thumbnail_path')) {
            $reservationColumns[] = 'form_image_thumbnail_path';
        }

        if (!empty($reservationColumns)) {
            Schema::table('laboratory_reservations', function (Blueprint $table) use ($reservationColumns) {
                $table->dropColumn($reservationColumns);
            });
        }

        if (Schema::hasColumn('computer_laboratories', 'requires_image')) {
            Schema::table('computer_laboratories', function (Blueprint $table) {
                $table->dropColumn('requires_image');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('laboratory_reservations', 'form_image_path')) {
            Schema::table('laboratory_reservations', function (Blueprint $table) {
                $table->string('form_image_path')->nullable();
            });
        }

        if (!Schema::hasColumn('laboratory_reservations', 'form_image_thumbnail_path')) {
            Schema::table('laboratory_reservations', function (Blueprint $table) {
                $table->string('form_image_thumbnail_path')->nullable();
            });
        }

        if (!Schema::hasColumn('computer_laboratories', 'requires_image')) {
            Schema::table('computer_laboratories', function (Blueprint $table) {
                $table->boolean('requires_image')->default(false);
            });
        }
    }
};
