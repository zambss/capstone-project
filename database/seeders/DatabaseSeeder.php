<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('PRAGMA foreign_keys = OFF');
        DB::table('telurs')->truncate();
        DB::table('pakans')->truncate();
        DB::table('kandangs')->truncate();
        DB::table('users')->truncate();
        DB::statement('PRAGMA foreign_keys = ON');

        // ── Kandang ──────────────────────────────────────────────
        $kd01 = DB::table('kandangs')->insertGetId([
            'kode'       => 'KDG-01',
            'nama'       => 'Kandang 01 — Blok Timur',
            'keterangan' => 'Ayam petelur fase produksi puncak, populasi ±850 ekor.',
            'status'     => 'Aktif',
            'created_by' => 'Denny Prasetyo',
            'created_at' => now()->subDays(90),
            'updated_at' => now()->subDays(90),
        ]);
        $kd02 = DB::table('kandangs')->insertGetId([
            'kode'       => 'KDG-02',
            'nama'       => 'Kandang 02 — Blok Barat',
            'keterangan' => 'Ayam petelur fase awal produksi, populasi ±500 ekor.',
            'status'     => 'Aktif',
            'created_by' => 'Denny Prasetyo',
            'created_at' => now()->subDays(75),
            'updated_at' => now()->subDays(75),
        ]);
        $kd03 = DB::table('kandangs')->insertGetId([
            'kode'       => 'KDG-03',
            'nama'       => 'Kandang 03 — Blok Utara',
            'keterangan' => 'Kosong untuk perawatan & sanitasi (kandang istirahat).',
            'status'     => 'Nonaktif',
            'created_by' => 'Denny Prasetyo',
            'created_at' => now()->subDays(70),
            'updated_at' => now()->subDays(70),
        ]);

        // ── Users ─────────────────────────────────────────────────
        DB::table('users')->insert([
            ['name' => 'Denny Prasetyo',  'email' => 'owner@arkafarm.id',  'password' => bcrypt('arka123'), 'role' => 'Owner', 'created_at' => now()->subDays(95), 'updated_at' => now()->subDays(95)],
            ['name' => 'Sari Wulandari',  'email' => 'admin@arkafarm.id',  'password' => bcrypt('arka123'), 'role' => 'Admin', 'created_at' => now()->subDays(80), 'updated_at' => now()->subDays(80)],
            ['name' => 'Budi Santoso',    'email' => 'budi@arkafarm.id',   'password' => bcrypt('arka123'), 'role' => 'Admin', 'created_at' => now()->subDays(55), 'updated_at' => now()->subDays(55)],
        ]);

        // ── Generate data 75 hari ─────────────────────────────────
        $feedNotes = ['', '', '', '', 'Pakan tambahan sore hari', '', 'Pakan diganti batch baru', ''];
        $eggNotes  = ['', '', '', '', 'Sortir telur pecah sebagian kecil', '', 'Produksi lancar', ''];
        $operators = ['Sari Wulandari', 'Budi Santoso'];
        $days = 75;

        $pakan = [];
        $telur = [];

        // Gunakan seed deterministik agar data konsisten
        $seed = 20261110;
        $rng  = function () use (&$seed) {
            $seed = ($seed * 1664525 + 1013904223) & 0xFFFFFFFF;
            return ($seed & 0x7FFFFFFF) / 0x7FFFFFFF;
        };

        for ($i = $days; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->toDateString();
            $dow     = now()->subDays($i)->dayOfWeek; // 0=Sun
            $ts      = now()->subDays($i)->addHours(1);

            // Kandang 01 — populasi besar
            if ($rng() > 0.03) {
                $butir = (int) round(690 + $rng() * 70 - ($dow === 0 ? 25 : 0));
                $avgG  = 59.5 + $rng() * 3;
                $berat = round(($butir * $avgG) / 1000, 2);
                $pakan_kg = round($berat * (2.06 + $rng() * 0.16), 1);
                $op = $operators[(int)($rng() > 0.5)];

                $telur[] = [
                    'kandang_id'   => $kd01,
                    'tanggal'      => $tanggal,
                    'jumlah_butir' => $butir,
                    'berat_kg'     => $berat,
                    'catatan'      => $eggNotes[(int)($rng() * count($eggNotes)) % count($eggNotes)],
                    'created_by'   => $op,
                    'created_at'   => $ts,
                    'updated_at'   => $ts,
                ];
                $pakan[] = [
                    'kandang_id' => $kd01,
                    'tanggal'    => $tanggal,
                    'jumlah_kg'  => $pakan_kg,
                    'catatan'    => $feedNotes[(int)($rng() * count($feedNotes)) % count($feedNotes)],
                    'created_by' => $op,
                    'created_at' => $ts,
                    'updated_at' => $ts,
                ];
            }

            // Kandang 02 — populasi menengah
            if ($rng() > 0.05) {
                $butir = (int) round(400 + $rng() * 45 - ($dow === 0 ? 15 : 0));
                $avgG  = 60.5 + $rng() * 3;
                $berat = round(($butir * $avgG) / 1000, 2);
                $pakan_kg = round($berat * (2.12 + $rng() * 0.18), 1);
                $ts2 = now()->subDays($i)->addHours(2);

                $telur[] = [
                    'kandang_id'   => $kd02,
                    'tanggal'      => $tanggal,
                    'jumlah_butir' => $butir,
                    'berat_kg'     => $berat,
                    'catatan'      => $eggNotes[(int)($rng() * count($eggNotes)) % count($eggNotes)],
                    'created_by'   => 'Sari Wulandari',
                    'created_at'   => $ts2,
                    'updated_at'   => $ts2,
                ];
                $pakan[] = [
                    'kandang_id' => $kd02,
                    'tanggal'    => $tanggal,
                    'jumlah_kg'  => $pakan_kg,
                    'catatan'    => $feedNotes[(int)($rng() * count($feedNotes)) % count($feedNotes)],
                    'created_by' => 'Sari Wulandari',
                    'created_at' => $ts2,
                    'updated_at' => $ts2,
                ];
            }

            // Kandang 03 — hanya data lama (> 42 hari lalu)
            if ($i > 42 && $rng() > 0.4) {
                $butir = (int) round(560 + $rng() * 40);
                $berat = round(($butir * 61) / 1000, 2);
                $pakan_kg = round($berat * 2.15, 1);
                $ts3 = now()->subDays($i)->addHours(3);

                $telur[] = [
                    'kandang_id'   => $kd03,
                    'tanggal'      => $tanggal,
                    'jumlah_butir' => $butir,
                    'berat_kg'     => $berat,
                    'catatan'      => 'Sebelum kandang diistirahatkan',
                    'created_by'   => 'Denny Prasetyo',
                    'created_at'   => $ts3,
                    'updated_at'   => $ts3,
                ];
                $pakan[] = [
                    'kandang_id' => $kd03,
                    'tanggal'    => $tanggal,
                    'jumlah_kg'  => $pakan_kg,
                    'catatan'    => 'Sebelum kandang diistirahatkan',
                    'created_by' => 'Denny Prasetyo',
                    'created_at' => $ts3,
                    'updated_at' => $ts3,
                ];
            }
        }

        // Insert dalam batch
        foreach (array_chunk($pakan, 100) as $chunk) {
            DB::table('pakans')->insert($chunk);
        }
        foreach (array_chunk($telur, 100) as $chunk) {
            DB::table('telurs')->insert($chunk);
        }

        $this->command->info('✅ Seed selesai: ' . count($pakan) . ' catatan pakan, ' . count($telur) . ' catatan telur.');
    }
}
