<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\News;
use App\Models\Page;
use App\Models\PopupSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'admin@dpmptsp.local',
        ], [
            'name' => 'Admin DPMPTSP',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        PopupSetting::query()->updateOrCreate([
            'title' => 'Informasi Utama DPMPTSP Kabupaten Kediri',
        ], [
            'image_path' => null,
            'sort_order' => 1,
            'is_active' => false,
        ]);

        $profilPage = Page::query()->updateOrCreate([
            'slug' => 'profil-singkat',
        ], [
            'title' => 'Profil Singkat DPMPTSP',
            'excerpt' => 'Gambaran umum pelayanan DPMPTSP Kabupaten Kediri.',
            'content' => '<p>DPMPTSP Kabupaten Kediri berkomitmen memberikan layanan perizinan dan investasi yang transparan, cepat, dan akuntabel.</p><p>Halaman ini dapat dikelola penuh dari panel admin.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $maklumatPage = Page::query()->updateOrCreate([
            'slug' => 'maklumat-pelayanan',
        ], [
            'title' => 'Maklumat Pelayanan',
            'excerpt' => 'Maklumat pelayanan publik DPMPTSP.',
            'content' => '<p>Kami siap memberikan pelayanan terbaik sesuai standar yang berlaku.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        News::query()->updateOrCreate([
            'slug' => 'public-hearing-perda-penanaman-modal',
        ], [
            'title' => 'DPMPTSP Kabupaten Kediri Melaksanakan Public Hearing Penyusunan Perda Penanaman Modal',
            'excerpt' => 'Kegiatan public hearing menjadi bagian dari penyusunan kebijakan investasi yang partisipatif dan responsif terhadap kebutuhan daerah.',
            'content' => '<p>DPMPTSP Kabupaten Kediri menyelenggarakan public hearing sebagai bagian dari penyusunan Perda Penanaman Modal.</p><p>Konten berita ini dapat diedit, disimpan sebagai draft, atau dipublikasikan melalui admin.</p>',
            'status' => 'published',
            'published_at' => now()->subDays(3),
        ]);

        News::query()->updateOrCreate([
            'slug' => 'apkasi-otonomi-expo-2024',
        ], [
            'title' => 'Kabupaten Kediri Ikut Serta Dalam Event Apkasi Otonomi Expo Tahun 2024',
            'excerpt' => 'Partisipasi ini menjadi sarana promosi investasi, potensi daerah, dan pelayanan publik Kabupaten Kediri.',
            'content' => '<p>Kabupaten Kediri berpartisipasi aktif dalam Apkasi Otonomi Expo 2024 untuk memperluas eksposur potensi daerah.</p>',
            'status' => 'published',
            'published_at' => now()->subDays(10),
        ]);

        $profilMenu = Menu::query()->updateOrCreate([
            'slug' => 'profil',
        ], [
            'title' => 'Profil',
            'type' => 'page',
            'page_id' => $profilPage->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Menu::query()->updateOrCreate([
            'slug' => 'maklumat-pelayanan',
        ], [
            'title' => 'Maklumat Pelayanan',
            'parent_id' => $profilMenu->id,
            'type' => 'page',
            'page_id' => $maklumatPage->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Menu::query()->updateOrCreate([
            'slug' => 'berita',
        ], [
            'title' => 'Berita',
            'type' => 'news_index',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Menu::query()->updateOrCreate([
            'slug' => 'oss',
        ], [
            'title' => 'OSS',
            'type' => 'custom_url',
            'custom_url' => 'https://oss.go.id',
            'sort_order' => 3,
            'is_active' => true,
        ]);
    }
}
