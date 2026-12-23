<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'name_ar')) {
                $table->string('name_ar')->nullable()->after('name');
            }
        });

        Schema::table('notes', function (Blueprint $table) {
            if (! Schema::hasColumn('notes', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->index('user_id');
            }
            if (! Schema::hasColumn('notes', 'date')) {
                $table->date('date')->nullable()->after('title');
            }
            if (! Schema::hasColumn('notes', 'transferred_to_note_id')) {
                $table->unsignedBigInteger('transferred_to_note_id')->nullable();
            }
            if (! Schema::hasColumn('notes', 'transferred_amount')) {
                $table->decimal('transferred_amount', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('notes', 'received_from_note_id')) {
                $table->unsignedBigInteger('received_from_note_id')->nullable();
            }
            if (! Schema::hasColumn('notes', 'received_amount')) {
                $table->decimal('received_amount', 12, 2)->default(0);
            }
        });

        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->index('user_id');
            }
            if (! Schema::hasColumn('transactions', 'expense_type_id')) {
                $table->unsignedBigInteger('expense_type_id')->nullable();
                $table->index('expense_type_id');
            }
            if (! Schema::hasColumn('transactions', 'account_owner')) {
                $table->string('account_owner')->nullable();
            }
        });

        Schema::table('transaction_images', function (Blueprint $table) {
            if (! Schema::hasColumn('transaction_images', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            }
        });
    }

    public function down(): void
    {
        // Intentionally empty: production MySQL already has these columns.
    }
};
