<?php

namespace Database\Seeders;

use App\Models\Bid;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Semua akun demo memakai password: password */
    public function run(): void
    {
        $accounts = [
            'admin'  => ['Admin Garuda', 'admin@example.com', 'admin'],
            'budi'   => ['Budi Santoso', 'budi@example.com', 'client'],
            'siti'   => ['Siti Rahayu', 'siti@example.com', 'client'],
            'agus'   => ['Agus Wijaya', 'agus@example.com', 'client'],
            'dewi'   => ['Dewi Lestari', 'dewi@example.com', 'developer'],
            'eko'    => ['Eko Prasetyo', 'eko@example.com', 'developer'],
            'fitri'  => ['Fitri Handayani', 'fitri@example.com', 'developer'],
            'gilang' => ['Gilang Ramadhan', 'gilang@example.com', 'developer'],
        ];

        $users = [];
        foreach ($accounts as $key => [$name, $email, $role]) {
            $users[$key] = User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'password',
                'role' => $role,
            ]);
        }

        $projectRows = [
            1 => ['budi', 'Website Toko Batik Online', 'Membutuhkan toko online dengan katalog produk, keranjang, dan halaman kontak. Desain responsif.', 'Web', 5000000, 10000000, '2027-12-31', 'open'],
            2 => ['budi', 'Aplikasi Kasir Android', 'Aplikasi kasir sederhana untuk warung: catat transaksi, laporan harian, cetak struk via Bluetooth.', 'Mobile', 8000000, 15000000, '2027-11-30', 'open'],
            3 => ['siti', 'Redesain Logo dan UI Kit', 'Redesain identitas visual startup kuliner beserta UI kit untuk aplikasi pemesanan.', 'Desain', 2000000, 4000000, '2026-09-01', 'closed'],
            4 => ['siti', 'Dashboard Analitik Penjualan', 'Dashboard grafik penjualan bulanan dari file CSV, dengan filter per cabang dan ekspor laporan.', 'Data', 6000000, 12000000, '2027-10-15', 'open'],
            5 => ['agus', 'Chatbot Layanan Pelanggan', 'Chatbot FAQ untuk situs sekolah, dapat dijawab dalam bahasa Indonesia.', 'AI', 4000000, 8000000, '2026-08-20', 'open'],
            6 => ['agus', 'Sistem Absensi Sekolah', 'Sistem absensi siswa berbasis web dengan rekap per kelas dan laporan bulanan untuk wali kelas.', 'Web', 7000000, 14000000, '2026-07-10', 'closed'],
            7 => ['budi', 'Migrasi Database ke MySQL', 'Memindahkan data inventaris dari spreadsheet ke MySQL dan membuat skrip impor.', 'Data', 3000000, 6000000, '2026-06-30', 'closed'],
            8 => ['siti', 'Landing Page Event Kampus', 'Satu halaman informasi acara seminar teknologi dengan formulir pendaftaran sederhana.', 'Web', 1500000, 3000000, '2027-09-01', 'open'],
        ];

        $projects = [];
        foreach ($projectRows as $no => [$owner, $title, $description, $category, $min, $max, $deadline, $status]) {
            $projects[$no] = Project::create([
                'client_id' => $users[$owner]->id,
                'title' => $title,
                'description' => $description,
                'category' => $category,
                'budget_min' => $min,
                'budget_max' => $max,
                'bid_deadline' => $deadline,
                'status' => $status,
            ]);
        }

        // [no. proyek, developer, harga, durasi (hari), proposal, status]
        $bidRows = [
            [1, 'dewi', 8500000, 30, 'Saya akan membangun dengan PHP dan MySQL, lengkap dengan panel admin produk.', 'pending'],
            [1, 'eko', 7000000, 40, 'Pengalaman 3 tahun membuat toko online. Termasuk pelatihan penggunaan.', 'pending'],
            [1, 'fitri', 9500000, 25, 'Desain premium bernuansa batik, dukungan perawatan 3 bulan.', 'pending'],
            [2, 'dewi', 12000000, 45, 'Aplikasi native Kotlin, dukungan printer Bluetooth termasuk.', 'pending'],
            [2, 'gilang', 10000000, 50, 'Memakai Flutter agar bisa juga dipakai di iOS nanti.', 'pending'],
            [3, 'eko', 3000000, 14, 'Tiga konsep logo dan UI kit lengkap di Figma.', 'accepted'],
            [3, 'fitri', 3500000, 10, 'Revisi tak terbatas selama 2 minggu.', 'rejected'],
            [4, 'gilang', 9000000, 35, 'Dashboard dengan Chart dan ekspor PDF.', 'pending'],
            [4, 'dewi', 11000000, 30, 'Termasuk modul impor CSV otomatis.', 'pending'],
            [4, 'eko', 7500000, 45, 'Fokus pada grafik interaktif dan filter cabang.', 'pending'],
            [5, 'fitri', 6000000, 30, 'Chatbot berbasis aturan dengan basis pengetahuan FAQ sekolah.', 'pending'],
            [6, 'gilang', 11000000, 40, 'Sistem lengkap dengan rekap otomatis dan ekspor Excel.', 'accepted'],
            [6, 'dewi', 13000000, 35, 'Termasuk aplikasi pemindai kode QR untuk absensi.', 'rejected'],
            [7, 'eko', 4500000, 15, 'Skrip impor dengan validasi data dan laporan galat.', 'accepted'],
            [7, 'fitri', 5000000, 12, 'Termasuk dokumentasi skema dan pelatihan singkat.', 'rejected'],
        ];

        foreach ($bidRows as [$no, $dev, $price, $days, $proposal, $status]) {
            Bid::create([
                'project_id' => $projects[$no]->id,
                'developer_id' => $users[$dev]->id,
                'price' => $price,
                'duration_days' => $days,
                'proposal' => $proposal,
                'status' => $status,
            ]);
        }
    }
}
