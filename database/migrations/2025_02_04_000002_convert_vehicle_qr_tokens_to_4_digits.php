<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $vehicles = DB::table('vehicles')->get();
        $used = [];
        foreach ($vehicles as $v) {
            if (preg_match('/^\d{4}$/', $v->qr_token)) {
                $used[(int) $v->qr_token] = true;
                continue;
            }
            for ($i = 0; $i < 500; $i++) {
                $code = (string) random_int(1000, 9999);
                if (isset($used[(int) $code])) {
                    continue;
                }
                if (DB::table('vehicles')->where('qr_token', $code)->exists()) {
                    $used[(int) $code] = true;
                    continue;
                }
                DB::table('vehicles')->where('id', $v->id)->update(['qr_token' => $code]);
                $used[(int) $code] = true;
                break;
            }
        }
    }

    public function down(): void
    {
        // Cannot safely revert to UUIDs
    }
};
