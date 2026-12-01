<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $defaults = require config_path('portfolio.php');

        foreach (DB::table('site_profiles')->get() as $profile) {
            if ($profile->content === null) {
                continue;
            }

            $content = json_decode($profile->content, true, 512, JSON_THROW_ON_ERROR);

            $content['role'] = $defaults['role'];
            $content['lead'] = $defaults['lead'];
            $content['about'] = $defaults['about'];
            $content['highlights'] = $defaults['highlights'];
            $content['portfolio_intro'] = $defaults['portfolio_intro'];
            $content['experiences'] = $defaults['experiences'];
            $content['skills'] = $defaults['skills'];

            DB::table('site_profiles')->where('id', $profile->id)->update([
                'content' => json_encode($content, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => now(),
            ]);
        }

        if (! DB::table('work_items')->exists()) {
            return;
        }

        $projectUpdates = [
            'Kalkulator PoF TARMOC' => [
                'summary' => 'Aplikasi kalkulator web untuk Tarmoc Media Converter POF yang membantu pelanggan memperkirakan tegangan adaptor minimum, panjang kabel maksimum, atau daya perangkat berdasarkan data uji, dilengkapi grafik perbandingan adaptor interaktif. Live di kalkulator-pof.opsys.web.id.',
                'role' => 'Menganalisis kebutuhan pelanggan, merancang tiga mode perhitungan, mengarahkan implementasi aplikasi berbantuan AI, serta melakukan pengujian hasil dan deployment self-hosted via Cloudflare Tunnel',
                'outcome' => 'Pelanggan dapat membandingkan kebutuhan adaptor, jarak kabel, dan daya perangkat dalam satu kalkulator tanpa login, dengan grafik serta penjelasan hasil yang mudah dibaca.',
            ],
            'Katalog Digital Produk Tarmoc' => [
                'summary' => 'Katalog web untuk produk jaringan dan fiber optic Tarmoc (switch, media converter, transceiver, kabel fiber optic, dan alat uji) dengan informasi harga, ketersediaan gudang, fitur unduh PDF, serta akses cepat ke tim sales dan technical support.',
                'role' => 'Menganalisis kebutuhan informasi produk, menyusun struktur katalog dan navigasi, serta mengimplementasikan katalog digital berbantuan AI hingga siap diakses pelanggan',
                'outcome' => 'Informasi produk, harga, dan ketersediaan gudang tersedia dalam satu katalog digital yang mudah diakses pelanggan dan tim sales.',
            ],
            'Admin Workspace: Manajemen RMA, Komplain & Retur' => [
                'summary' => 'Dashboard operasional internal yang diimplementasikan secara AI-assisted untuk sekitar 30 pengguna guna memusatkan pencatatan tiket komplain, proses retur/RMA, bukti foto/video, dan riwayat penanganan tim after-sales.',
                'role' => 'Melakukan requirement gathering, pemetaan alur kerja RMA/komplain, implementasi aplikasi berbantuan AI, functional testing & UAT bersama tim operasional, serta self-hosted deployment melalui Cloudflare Tunnel',
                'outcome' => 'Digunakan oleh sekitar 30 pengguna internal untuk memusatkan pencatatan komplain, retur/RMA, dan riwayat tindak lanjut after-sales dalam satu dashboard.',
            ],
            'Structured Re-cabling CCTV' => [
                'summary' => 'Peremajaan jalur kabel CCTV eksisting yang sudah tidak layak pakai melalui audit jalur, penarikan ulang kabel terstruktur, terminasi konektor, serta pengujian kestabilan daya dan konektivitas hingga seluruh kamera kembali normal.',
                'role' => 'Melakukan audit jalur kabel eksisting, penarikan ulang kabel secara terstruktur, terminasi konektor daya dan sinyal, serta pengujian kestabilan seluruh titik kamera CCTV',
                'outcome' => 'Seluruh titik kamera CCTV kembali beroperasi normal dengan jalur kabel rapi, suplai daya stabil, dan konektivitas teruji.',
            ],
            'Garansi System: Portal Pelacakan Klaim Garansi' => [
                'summary' => 'Sistem pengelolaan klaim garansi untuk 5 pengguna internal tim after-sales dengan pembaruan status real-time, tautan pelacakan mandiri bagi pelanggan, serta integrasi tindak lanjut via WhatsApp.',
                'role' => 'Menganalisis alur klaim garansi, merancang portal pelacakan pelanggan dan integrasi WhatsApp, mengarahkan implementasi berbantuan AI, serta melaksanakan UAT dan deployment self-hosted',
                'outcome' => 'Digunakan oleh 5 pengguna internal after-sales; pelanggan dapat melacak status klaim garansi secara langsung beserta tindak lanjut via WhatsApp.',
            ],
            'Konten Workspace: Manajemen Alur Produksi Konten' => [
                'summary' => 'Workspace internal untuk 6 pengguna guna mendigitalisasi alur produksi materi teknis dan video, mulai dari pengajuan request, pengelolaan aset, penugasan editor, riwayat versi, review, revisi, hingga persetujuan.',
                'role' => 'Memetakan alur kerja produksi konten, menyusun spesifikasi fitur review dan revisi, mengimplementasikan aplikasi berbantuan AI, serta menjalankan pengujian iteratif bersama tim',
                'outcome' => 'Digunakan oleh 6 pengguna untuk menyusun alur permintaan video, pengelolaan aset, review, revisi, dan persetujuan dalam satu workspace.',
            ],
            'JagaTempo: Aplikasi Pengingat Web & Android' => [
                'summary' => 'Aplikasi pengingat lintas platform (Web & Android) yang diimplementasikan secara AI-assisted menggunakan Flutter (Dart) dan Supabase, mencakup 8 kategori jadwal, pengingat berulang, pelacakan masa berlaku, dan riwayat penyelesaian. Live di jagatempo.opsys.web.id.',
                'role' => 'Merancang alur pengingat dan kategori jadwal, mengarahkan implementasi lintas platform berbantuan AI, melakukan pengujian iteratif, serta menyiapkan sinkronisasi data dan deployment',
                'outcome' => 'Jadwal penting dari delapan kategori terpusat dalam satu aplikasi, dengan riwayat penyelesaian dan akses melalui web maupun Android.',
            ],
        ];

        foreach ($projectUpdates as $title => $attributes) {
            DB::table('work_items')->where('title', $title)->update([
                ...$attributes,
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Portfolio positioning sync is retained on rollback.
     */
    public function down(): void {}
};
