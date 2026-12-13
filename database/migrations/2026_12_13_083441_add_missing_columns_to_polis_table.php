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
        Schema::table('polis', function (Blueprint $table) {
        if (!Schema::hasColumn('polis', 'name')) {
            $table->string('name')->after('id');
        }
        if (!Schema::hasColumn('polis', 'code')) {
            $table->string('code')->nullable()->unique();
        }
        if (!Schema::hasColumn('polis', 'description')) {
            $table->text('description')->nullable();
        }
        if (!Schema::hasColumn('polis', 'is_active')) {
            $table->boolean('is_active')->default(true);
        }
    });
    }

    /**
     * Reverse the migrations.
     */
   
public function down(): void
{
    Schema::table('polis', function (Blueprint $table) {
        foreach (['code', 'description', 'is_active', 'name'] as $column) {
            if (Schema::hasColumn('polis', $column)) {
                $table->dropColumn($column);
            }
        }
    });
}
};
