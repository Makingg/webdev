<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    protected function sqliteLogIdExpression(): string
    {
        return "'LOG-' || UPPER(HEX(RANDOMBLOB(3)))";
    }

    protected function mysqlLogIdExpression(): string
    {
        return "CONCAT('LOG-', UPPER(LEFT(REPLACE(UUID(), '-', ''), 6)))";
    }

    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            DB::unprepared("
                CREATE TRIGGER Log_New_Unit
                AFTER INSERT ON units
                FOR EACH ROW
                BEGIN
                    INSERT INTO maintenance_logs (log_id, terminal_number, status, notes, log_date, created_at, updated_at)
                    VALUES (
                        {$this->sqliteLogIdExpression()},
                        NEW.terminal_number,
                        'Active',
                        'Unit added to PisoSys.',
                        NEW.activation_date,
                        CURRENT_TIMESTAMP,
                        CURRENT_TIMESTAMP
                    );
                END
            ");

            DB::unprepared("
                CREATE TRIGGER Log_Unit_Status_Change
                AFTER INSERT ON maintenance_logs
                FOR EACH ROW
                BEGIN
                    SELECT 1;
                END
            ");

            DB::unprepared("
                CREATE TRIGGER Update_Dashboard_After_Revenue_Entry
                AFTER INSERT ON collections
                FOR EACH ROW
                BEGIN
                    INSERT INTO maintenance_logs (log_id, terminal_number, status, notes, log_date, created_at, updated_at)
                    VALUES (
                        {$this->sqliteLogIdExpression()},
                        NEW.terminal_number,
                        COALESCE((SELECT status FROM units WHERE terminal_number = NEW.terminal_number), 'Active'),
                        'Revenue entry recorded: PHP ' || printf('%.2f', NEW.amount_collected),
                        NEW.collection_date,
                        CURRENT_TIMESTAMP,
                        CURRENT_TIMESTAMP
                    );
                END
            ");

            return;
        }

        DB::unprepared("
            CREATE TRIGGER Log_New_Unit
            AFTER INSERT ON units
            FOR EACH ROW
            BEGIN
                INSERT INTO maintenance_logs (log_id, terminal_number, status, notes, log_date, created_at, updated_at)
                VALUES (
                    {$this->mysqlLogIdExpression()},
                    NEW.terminal_number,
                    'Active',
                    'Unit added to PisoSys.',
                    NEW.activation_date,
                    NOW(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER Log_Unit_Status_Change
            AFTER INSERT ON maintenance_logs
            FOR EACH ROW
            BEGIN
                SET @pisosys_trigger_status_log = 1;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER Update_Dashboard_After_Revenue_Entry
            AFTER INSERT ON collections
            FOR EACH ROW
            BEGIN
                INSERT INTO maintenance_logs (log_id, terminal_number, status, notes, log_date, created_at, updated_at)
                VALUES (
                    {$this->mysqlLogIdExpression()},
                    NEW.terminal_number,
                    COALESCE((SELECT status FROM units WHERE terminal_number = NEW.terminal_number), 'Active'),
                    CONCAT('Revenue entry recorded: PHP ', FORMAT(NEW.amount_collected, 2)),
                    NEW.collection_date,
                    NOW(),
                    NOW()
                );
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS Log_New_Unit');
        DB::unprepared('DROP TRIGGER IF EXISTS Log_Unit_Status_Change');
        DB::unprepared('DROP TRIGGER IF EXISTS Update_Dashboard_After_Revenue_Entry');
    }
};
