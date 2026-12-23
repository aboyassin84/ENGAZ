<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        Schema::disableForeignKeyConstraints();

        DB::statement('CREATE TABLE transactions_new (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            user_id INTEGER NULL,
            note_id INTEGER NOT NULL,
            project_id INTEGER NULL,
            expense_type_id INTEGER NULL,
            amount NUMERIC NOT NULL,
            description TEXT NOT NULL,
            date DATE NOT NULL,
            notes TEXT NULL,
            expense_type VARCHAR NULL,
            account_owner VARCHAR NULL,
            image_path VARCHAR NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL
        )');

        DB::statement('INSERT INTO transactions_new (
            id, user_id, note_id, project_id, expense_type_id, amount, description, date, notes, expense_type, account_owner, image_path, created_at, updated_at
        ) SELECT
            id, user_id, note_id, project_id, expense_type_id, amount, description, date, notes, expense_type, account_owner, image_path, created_at, updated_at
        FROM transactions');

        DB::statement('DROP TABLE transactions');
        DB::statement('ALTER TABLE transactions_new RENAME TO transactions');
        DB::statement('CREATE INDEX IF NOT EXISTS transactions_user_id_index ON transactions (user_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS transactions_expense_type_id_index ON transactions (expense_type_id)');

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        //
    }
};
