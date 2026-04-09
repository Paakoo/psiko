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
        Schema::table('questions', function (Blueprint $table) {
            // Make text columns nullable for image-based questions
            $table->text('question')->nullable()->change();
            $table->text('option_a')->nullable()->change();
            $table->text('option_b')->nullable()->change();
            $table->text('option_c')->nullable()->change();
            $table->text('option_d')->nullable()->change();
            
            // Add image path columns
            $table->string('question_image')->nullable()->after('question');
            $table->string('option_a_image')->nullable()->after('option_a');
            $table->string('option_b_image')->nullable()->after('option_b');
            $table->string('option_c_image')->nullable()->after('option_c');
            $table->string('option_d_image')->nullable()->after('option_d');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn([
                'question_image',
                'option_a_image',
                'option_b_image',
                'option_c_image',
                'option_d_image',
            ]);
            
            // Revert nullable changes
            $table->text('question')->nullable(false)->change();
            $table->text('option_a')->nullable(false)->change();
            $table->text('option_b')->nullable(false)->change();
            $table->text('option_c')->nullable(false)->change();
            $table->text('option_d')->nullable(false)->change();
        });
    }
};
