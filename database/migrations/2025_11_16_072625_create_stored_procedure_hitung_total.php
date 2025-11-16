<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE PROCEDURE hitung_total(IN pid INT)
            BEGIN
                SELECT SUM(menus.harga * pesanan_details.jumlah) AS total
                FROM pesanans
                JOIN pesanan_details ON pesanan_details.idpesanan = pesanans.idpesanan
                JOIN menus ON menus.idmenu = pesanan_details.idmenu
                WHERE pesanans.idpesanan = pid;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS hitung_total');
    }
};
