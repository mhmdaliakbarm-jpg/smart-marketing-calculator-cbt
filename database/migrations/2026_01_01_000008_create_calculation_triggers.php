<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * TRIGGER database: setiap ada perhitungan dibuat / dihapus,
     * database sendiri menulis baris ke tabel activity_logs
     * (tanpa kode PHP). Mendukung MySQL/MariaDB dan SQLite.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'])) {
            DB::unprepared("
                CREATE TRIGGER trg_calculations_after_insert
                AFTER INSERT ON calculations FOR EACH ROW
                INSERT INTO activity_logs (user_id, calculation_id, action, description, created_at, updated_at)
                VALUES (NEW.user_id, NEW.id, 'created', CONCAT('Menyimpan perhitungan: ', NEW.product_name), NOW(), NOW())
            ");

            DB::unprepared("
                CREATE TRIGGER trg_calculations_after_delete
                AFTER DELETE ON calculations FOR EACH ROW
                INSERT INTO activity_logs (user_id, calculation_id, action, description, created_at, updated_at)
                VALUES (OLD.user_id, OLD.id, 'deleted', CONCAT('Menghapus perhitungan: ', OLD.product_name), NOW(), NOW())
            ");
        } elseif ($driver === 'sqlite') {
            DB::unprepared("
                CREATE TRIGGER trg_calculations_after_insert
                AFTER INSERT ON calculations
                BEGIN
                    INSERT INTO activity_logs (user_id, calculation_id, action, description, created_at, updated_at)
                    VALUES (NEW.user_id, NEW.id, 'created', 'Menyimpan perhitungan: ' || NEW.product_name, datetime('now'), datetime('now'));
                END
            ");

            DB::unprepared("
                CREATE TRIGGER trg_calculations_after_delete
                AFTER DELETE ON calculations
                BEGIN
                    INSERT INTO activity_logs (user_id, calculation_id, action, description, created_at, updated_at)
                    VALUES (OLD.user_id, OLD.id, 'deleted', 'Menghapus perhitungan: ' || OLD.product_name, datetime('now'), datetime('now'));
                END
            ");
        }
        // Driver lain (mis. PostgreSQL) memakai sintaks berbeda dan tidak dibuat di sini.
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_calculations_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_calculations_after_delete');
    }
};
