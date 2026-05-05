<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AllDataSeederRizky extends Seeder
{
    public function run(): void
    {
        // Matikan foreign key check agar tidak error
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Data Kurikulum
        DB::table('t_kurikulum_rizky')->insert([
            ['kode_kurikulum' => 'KUR001', 'nama_kurikulum' => 'Kurikulum 2013', 'tahun_ajaran' => 2024, 'is_aktif' => 1, 'keterangan' => 'Kurikulum Nasional', 'created_at' => now(), 'updated_at' => now()],
            ['kode_kurikulum' => 'KUR002', 'nama_kurikulum' => 'Kurikulum Merdeka', 'tahun_ajaran' => 2025, 'is_aktif' => 0, 'keterangan' => 'Kurikulum Baru', 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        // Data Kelas
        DB::table('t_kelas_rizky')->insert([
            ['kode_kelas' => 'KLS01', 'nama_kelas' => 'X RPL 1', 'tingkat' => 'X', 'jurusan' => 'RPL', 'kapasitas' => 36, 'created_at' => now(), 'updated_at' => now()],
            ['kode_kelas' => 'KLS02', 'nama_kelas' => 'X RPL 2', 'tingkat' => 'X', 'jurusan' => 'RPL', 'kapasitas' => 36, 'created_at' => now(), 'updated_at' => now()],
            ['kode_kelas' => 'KLS03', 'nama_kelas' => 'XI RPL 1', 'tingkat' => 'XI', 'jurusan' => 'RPL', 'kapasitas' => 32, 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        // Data Pelajaran
        DB::table('t_pelajaran_rizky')->insert([
            ['kode_pelajaran' => 'PJ001', 'nama_pelajaran' => 'Pemrograman Web', 'jumlah_jam' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pelajaran' => 'PJ002', 'nama_pelajaran' => 'Basis Data', 'jumlah_jam' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pelajaran' => 'PJ003', 'nama_pelajaran' => 'Pemrograman Mobile', 'jumlah_jam' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        // Data Guru
        DB::table('t_guru_rizky')->insert([
            ['nip' => '198001012001001', 'nama_guru' => 'Budi Santoso', 'mata_pelajaran' => 'Pemrograman Web', 'created_at' => now(), 'updated_at' => now()],
            ['nip' => '198002022002002', 'nama_guru' => 'Siti Aminah', 'mata_pelajaran' => 'Basis Data', 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        // Data Siswa
        DB::table('t_siswa_rizky')->insert([
            ['nis' => '2024001', 'nama_siswa' => 'Andi Pratama', 'kelas' => 'X RPL 1', 'created_at' => now(), 'updated_at' => now()],
            ['nis' => '2024002', 'nama_siswa' => 'Budi Setiawan', 'kelas' => 'X RPL 1', 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        // Data Jadwal
        DB::table('t_jadwal_rizky')->insert([
            ['kode_jadwal' => 'JD001', 'id_kelas' => 1, 'id_pelajaran' => 1, 'id_guru' => 1, 'hari' => 'Senin', 'jam_mulai' => '07:30', 'jam_selesai' => '09:00', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jadwal' => 'JD002', 'id_kelas' => 1, 'id_pelajaran' => 2, 'id_guru' => 2, 'hari' => 'Senin', 'jam_mulai' => '09:15', 'jam_selesai' => '10:45', 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        // Data Nilai (nilai_akhir dan grade akan dihitung otomatis oleh model)
        DB::table('t_nilai_rizky')->insert([
            ['kode_nilai' => 'NL001', 'id_siswa' => 1, 'id_pelajaran' => 1, 'id_kurikulum' => 1, 'nilai_tugas' => 85, 'nilai_uts' => 80, 'nilai_uas' => 90, 'created_at' => now(), 'updated_at' => now()],
            ['kode_nilai' => 'NL002', 'id_siswa' => 1, 'id_pelajaran' => 2, 'id_kurikulum' => 1, 'nilai_tugas' => 75, 'nilai_uts' => 78, 'nilai_uas' => 82, 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        // Nyalakan kembali foreign key check
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}