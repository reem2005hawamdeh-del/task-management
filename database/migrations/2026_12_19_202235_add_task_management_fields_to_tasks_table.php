<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('priority')->default('medium');

            $table->timestamp('completed_at')->nullable();

            $table->softDeletes();
        });

        // Preserve the creator of existing tasks
        DB::table('tasks')->update([
            'created_by' => DB::raw('user_id'),
        ]);
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn([
                'department_id',
                'created_by',
                'priority',
                'completed_at',
                'deleted_at',
            ]);
        });
    }
};