<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // No PostgreSQL, NaN é maior que qualquer valor numérico finito.
        DB::statement(<<<'SQL'
            ALTER TABLE transactions
                ADD CONSTRAINT transactions_expected_amount_positive
                    CHECK (expected_amount > 0 AND expected_amount <> 'NaN'),
                ADD CONSTRAINT transactions_settled_amount_positive
                    CHECK (settled_amount IS NULL OR (settled_amount > 0 AND settled_amount <> 'NaN')),
                ADD CONSTRAINT transactions_settlement_complete
                    CHECK ((settled_amount IS NULL) = (settled_on IS NULL))
            SQL);
    }

    public function down(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE transactions
                DROP CONSTRAINT transactions_expected_amount_positive,
                DROP CONSTRAINT transactions_settled_amount_positive,
                DROP CONSTRAINT transactions_settlement_complete
            SQL);
    }
};
