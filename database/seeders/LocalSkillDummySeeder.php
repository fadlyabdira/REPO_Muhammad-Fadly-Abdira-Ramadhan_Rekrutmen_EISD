<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class LocalSkillDummySeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | USERS
        |--------------------------------------------------------------------------
        */

        // Customer
        $budi = User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@localskill.test',
            'password' => 'password123',
            'no_telepon' => '081234567890',
            'alamat' => 'Bandung',
            'role' => 'customer',
        ]);

        $siti = User::create([
            'nama' => 'Siti Rahma',
            'email' => 'siti@localskill.test',
            'password' => 'password123',
            'no_telepon' => '081234567891',
            'alamat' => 'Bandung',
            'role' => 'customer',
        ]);

        $andi = User::create([
            'nama' => 'Andi Pratama',
            'email' => 'andi@localskill.test',
            'password' => 'password123',
            'no_telepon' => '081234567892',
            'alamat' => 'Bandung',
            'role' => 'customer',
        ]);

        // Provider
        $rizky = User::create([
            'nama' => 'Rizky Teknisi',
            'email' => 'rizky@localskill.test',
            'password' => 'password123',
            'no_telepon' => '081234567893',
            'alamat' => 'Bandung',
            'role' => 'provider',
        ]);

        $dimas = User::create([
            'nama' => 'Dimas Elektronik',
            'email' => 'dimas@localskill.test',
            'password' => 'password123',
            'no_telepon' => '081234567894',
            'alamat' => 'Cimahi',
            'role' => 'provider',
        ]);

        $nanda = User::create([
            'nama' => 'Nanda Kreatif',
            'email' => 'nanda@localskill.test',
            'password' => 'password123',
            'no_telepon' => '081234567895',
            'alamat' => 'Bandung',
            'role' => 'provider',
        ]);

        $fajar = User::create([
            'nama' => 'Fajar Komputer',
            'email' => 'fajar@localskill.test',
            'password' => 'password123',
            'no_telepon' => '081234567896',
            'alamat' => 'Jakarta',
            'role' => 'provider',
        ]);


        /*
        |--------------------------------------------------------------------------
        | PROVIDER PROFILES
        |--------------------------------------------------------------------------
        */

        ProviderProfile::create([
            'provider_id' => $rizky->id,
            'bio' => 'Teknisi komputer dan jaringan dengan pengalaman menangani berbagai masalah perangkat.',
            'pengalaman' => '5 tahun',
            'area_layanan' => 'Bandung',
            'bukti' => null,
            'status_verifikasi' => 'verified',
        ]);

        ProviderProfile::create([
            'provider_id' => $dimas->id,
            'bio' => 'Melayani perbaikan dan instalasi perangkat elektronik rumah tangga.',
            'pengalaman' => '4 tahun',
            'area_layanan' => 'Cimahi',
            'bukti' => null,
            'status_verifikasi' => 'verified',
        ]);

        ProviderProfile::create([
            'provider_id' => $nanda->id,
            'bio' => 'Fotografer lokal untuk berbagai kebutuhan dokumentasi dan acara.',
            'pengalaman' => '3 tahun',
            'area_layanan' => 'Bandung',
            'bukti' => null,
            'status_verifikasi' => 'verified',
        ]);

        ProviderProfile::create([
            'provider_id' => $fajar->id,
            'bio' => 'Melayani perbaikan komputer dan laptop.',
            'pengalaman' => '2 tahun',
            'area_layanan' => 'Jakarta',
            'bukti' => null,
            'status_verifikasi' => 'pending',
        ]);


        /*
        |--------------------------------------------------------------------------
        | CATEGORIES
        |--------------------------------------------------------------------------
        */

        $teknologi = Category::create([
            'nama_category' => 'Teknologi',
            'deskripsi' => 'Layanan yang berkaitan dengan komputer, laptop, dan jaringan.',
        ]);

        $elektronik = Category::create([
            'nama_category' => 'Elektronik',
            'deskripsi' => 'Layanan perbaikan dan instalasi perangkat elektronik.',
        ]);

        $rumahTangga = Category::create([
            'nama_category' => 'Rumah Tangga',
            'deskripsi' => 'Layanan untuk kebutuhan rumah tangga.',
        ]);

        $kreatif = Category::create([
            'nama_category' => 'Kreatif',
            'deskripsi' => 'Layanan kreatif dan dokumentasi secara langsung.',
        ]);

        $pendidikan = Category::create([
            'nama_category' => 'Pendidikan',
            'deskripsi' => 'Layanan pendidikan dan bimbingan secara langsung.',
        ]);

        $otomotif = Category::create([
            'nama_category' => 'Otomotif',
            'deskripsi' => 'Layanan perawatan dan perbaikan kendaraan.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | SKILLS
        |--------------------------------------------------------------------------
        */

        $computerRepair = Skill::create([
            'nama_skill' => 'Computer Repair',
            'deskripsi' => 'Kemampuan memperbaiki masalah komputer dan laptop.',
        ]);

        $networking = Skill::create([
            'nama_skill' => 'Networking',
            'deskripsi' => 'Kemampuan instalasi dan konfigurasi jaringan.',
        ]);

        $windows = Skill::create([
            'nama_skill' => 'Windows',
            'deskripsi' => 'Kemampuan instalasi dan konfigurasi sistem operasi Windows.',
        ]);

        $hardware = Skill::create([
            'nama_skill' => 'Hardware',
            'deskripsi' => 'Kemampuan menangani dan mengganti komponen perangkat keras.',
        ]);

        $instalasiListrik = Skill::create([
            'nama_skill' => 'Instalasi Listrik',
            'deskripsi' => 'Kemampuan instalasi dan perbaikan listrik rumah.',
        ]);

        $perbaikanElektronik = Skill::create([
            'nama_skill' => 'Perbaikan Elektronik',
            'deskripsi' => 'Kemampuan memperbaiki perangkat elektronik.',
        ]);

        $desainGrafis = Skill::create([
            'nama_skill' => 'Desain Grafis',
            'deskripsi' => 'Kemampuan membuat dan mengolah desain grafis.',
        ]);

        $fotografi = Skill::create([
            'nama_skill' => 'Fotografi',
            'deskripsi' => 'Kemampuan fotografi dan dokumentasi acara.',
        ]);

        $mengajarMatematika = Skill::create([
            'nama_skill' => 'Mengajar Matematika',
            'deskripsi' => 'Kemampuan memberikan bimbingan matematika secara langsung.',
        ]);

        $servisMotor = Skill::create([
            'nama_skill' => 'Servis Motor',
            'deskripsi' => 'Kemampuan melakukan perawatan dan perbaikan sepeda motor.',
        ]);

        $ac = Skill::create([
            'nama_skill' => 'AC & Pendingin',
            'deskripsi' => 'Kemampuan melakukan perawatan dan perbaikan AC.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | PROVIDER SKILLS
        |--------------------------------------------------------------------------
        */

        $rizky->skills()->attach([
            $computerRepair->id,
            $networking->id,
            $windows->id,
            $hardware->id,
        ]);

        $dimas->skills()->attach([
            $instalasiListrik->id,
            $perbaikanElektronik->id,
            $ac->id,
        ]);

        $nanda->skills()->attach([
            $fotografi->id,
            $desainGrafis->id,
        ]);

        $fajar->skills()->attach([
            $computerRepair->id,
            $windows->id,
            $hardware->id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | SERVICES
        |--------------------------------------------------------------------------
        */

        // Rizky
        $serviceLaptop = Service::create([
            'provider_id' => $rizky->id,
            'category_id' => $teknologi->id,
            'nama_service' => 'Perbaikan Laptop dan Komputer',
            'deskripsi' => 'Melayani pemeriksaan dan perbaikan masalah laptop maupun komputer.',
            'harga' => 75000,
            'status' => 'active',
        ]);

        $serviceInstallWindows = Service::create([
            'provider_id' => $rizky->id,
            'category_id' => $teknologi->id,
            'nama_service' => 'Instalasi Windows',
            'deskripsi' => 'Instalasi dan konfigurasi sistem operasi Windows.',
            'harga' => 100000,
            'status' => 'active',
        ]);

        $serviceNetworking = Service::create([
            'provider_id' => $rizky->id,
            'category_id' => $teknologi->id,
            'nama_service' => 'Instalasi Jaringan Rumah',
            'deskripsi' => 'Instalasi dan konfigurasi jaringan untuk rumah atau tempat usaha kecil.',
            'harga' => 150000,
            'status' => 'active',
        ]);

        // Dimas
        $serviceElektronik = Service::create([
            'provider_id' => $dimas->id,
            'category_id' => $elektronik->id,
            'nama_service' => 'Perbaikan Elektronik Rumah',
            'deskripsi' => 'Perbaikan berbagai perangkat elektronik rumah tangga.',
            'harga' => 100000,
            'status' => 'active',
        ]);

        $serviceListrik = Service::create([
            'provider_id' => $dimas->id,
            'category_id' => $rumahTangga->id,
            'nama_service' => 'Instalasi Listrik Rumah',
            'deskripsi' => 'Instalasi dan perbaikan instalasi listrik rumah.',
            'harga' => 150000,
            'status' => 'active',
        ]);

        $serviceAC = Service::create([
            'provider_id' => $dimas->id,
            'category_id' => $rumahTangga->id,
            'nama_service' => 'Servis dan Cuci AC',
            'deskripsi' => 'Perawatan, pembersihan, dan pemeriksaan AC.',
            'harga' => 75000,
            'status' => 'active',
        ]);

        // Nanda
        $serviceFotografi = Service::create([
            'provider_id' => $nanda->id,
            'category_id' => $kreatif->id,
            'nama_service' => 'Fotografi Acara',
            'deskripsi' => 'Dokumentasi foto untuk acara dan kegiatan secara langsung.',
            'harga' => 300000,
            'status' => 'active',
        ]);

        // Fajar - provider pending
        $serviceFajar = Service::create([
            'provider_id' => $fajar->id,
            'category_id' => $teknologi->id,
            'nama_service' => 'Servis Komputer',
            'deskripsi' => 'Pemeriksaan dan perbaikan komputer dan laptop.',
            'harga' => 75000,
            'status' => 'active',
        ]);


        /*
        |--------------------------------------------------------------------------
        | SERVICE SKILLS
        |--------------------------------------------------------------------------
        */

        $serviceLaptop->skills()->attach([
            $computerRepair->id,
            $hardware->id,
        ]);

        $serviceInstallWindows->skills()->attach([
            $computerRepair->id,
            $windows->id,
        ]);

        $serviceNetworking->skills()->attach([
            $networking->id,
        ]);

        $serviceElektronik->skills()->attach([
            $perbaikanElektronik->id,
        ]);

        $serviceListrik->skills()->attach([
            $instalasiListrik->id,
        ]);

        $serviceAC->skills()->attach([
            $ac->id,
        ]);

        $serviceFotografi->skills()->attach([
            $fotografi->id,
        ]);

        $serviceFajar->skills()->attach([
            $computerRepair->id,
            $hardware->id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | SERVICE REQUESTS
        |--------------------------------------------------------------------------
        */

        // Pending - untuk testing Cancel dari Customer
        $requestPending = ServiceRequest::create([
            'customer_id' => $budi->id,
            'service_id' => $serviceLaptop->id,
            'deskripsi_kebutuhan' => 'Laptop saya sering mati sendiri ketika digunakan.',
            'metode_pelayanan' => 'on_site',
            'lokasi_pelayanan' => 'Jl. Asia Afrika, Bandung',
            'tanggal_pelayanan' => now()->addDays(3)->toDateString(),
            'waktu_pelayanan' => '10:00',
            'status' => 'pending',
        ]);

        // Accepted - untuk testing Provider menerima request
        $requestAccepted = ServiceRequest::create([
            'customer_id' => $siti->id,
            'service_id' => $serviceElektronik->id,
            'deskripsi_kebutuhan' => 'Mesin cuci di rumah tidak dapat menyala.',
            'metode_pelayanan' => 'on_site',
            'lokasi_pelayanan' => 'Jl. Cibaduyut, Bandung',
            'tanggal_pelayanan' => now()->addDays(2)->toDateString(),
            'waktu_pelayanan' => '13:00',
            'status' => 'accepted',
        ]);

        // Completed - untuk testing Confirm dari Customer
        $requestCompleted = ServiceRequest::create([
            'customer_id' => $andi->id,
            'service_id' => $serviceAC->id,
            'deskripsi_kebutuhan' => 'AC kurang dingin dan perlu dibersihkan.',
            'metode_pelayanan' => 'at_provider',
            'lokasi_pelayanan' => null,
            'tanggal_pelayanan' => now()->subDays(1)->toDateString(),
            'waktu_pelayanan' => '09:00',
            'status' => 'completed',
        ]);

        // Confirmed - untuk testing Review
        $requestConfirmed = ServiceRequest::create([
            'customer_id' => $budi->id,
            'service_id' => $serviceNetworking->id,
            'deskripsi_kebutuhan' => 'Saya membutuhkan bantuan untuk memasang jaringan Wi-Fi di rumah.',
            'metode_pelayanan' => 'on_site',
            'lokasi_pelayanan' => 'Jl. Braga, Bandung',
            'tanggal_pelayanan' => now()->subDays(3)->toDateString(),
            'waktu_pelayanan' => '14:00',
            'status' => 'confirmed',
        ]);


        /*
        |--------------------------------------------------------------------------
        | CONVERSATION
        |--------------------------------------------------------------------------
        */

        $conversation = Conversation::create([
            'customer_id' => $budi->id,
            'provider_id' => $rizky->id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | MESSAGES
        |--------------------------------------------------------------------------
        */

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $budi->id,
            'isi_pesan' => 'Halo Kak Rizky, saya mau bertanya mengenai layanan perbaikan laptop.',
            'waktu_kirim' => now()->subMinutes(20),
            'status' => 'sent',
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $rizky->id,
            'isi_pesan' => 'Halo Budi, tentu. Silakan jelaskan masalah laptopnya.',
            'waktu_kirim' => now()->subMinutes(18),
            'status' => 'sent',
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $budi->id,
            'isi_pesan' => 'Laptop saya sering mati sendiri ketika digunakan.',
            'waktu_kirim' => now()->subMinutes(15),
            'status' => 'sent',
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $rizky->id,
            'isi_pesan' => 'Baik, nanti bisa saya periksa terlebih dahulu. Silakan ajukan Service Request melalui layanan yang tersedia.',
            'waktu_kirim' => now()->subMinutes(12),
            'status' => 'sent',
        ]);
    }
}