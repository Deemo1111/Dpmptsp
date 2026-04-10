<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\PopupSetting;

class HomeController extends Controller
{
    public function __invoke()
    {
        $latestNews = News::query()
            ->published()
            ->latest('published_at')
            ->latest()
            ->take(3)
            ->get();

        $services = [
            [
                'title' => 'OSS',
                'label' => 'Perizinan Pusat',
                'description' => 'Online Single Submission untuk perizinan berusaha terintegrasi pemerintah pusat.',
                'url' => 'https://oss.go.id',
            ],
            [
                'title' => 'KESATU',
                'label' => 'Perizinan Daerah',
                'description' => 'Kediri Satu Pintu untuk layanan perizinan dan administrasi daerah berbasis digital.',
                'url' => '#',
            ],
            [
                'title' => 'SIDAPOTIK',
                'label' => 'Investasi',
                'description' => 'Portal data potensi investasi Kabupaten Kediri untuk calon investor dan pelaku usaha.',
                'url' => '#',
            ],
        ];

        $investmentCards = [
            ['title' => 'Pertanian Modern', 'image' => 'images/pertanian-img.jfif', 'description' => 'Potensi komoditas unggulan dan hilirisasi sektor agro.'],
            ['title' => 'Pariwisata Alam', 'image' => 'images/air-terjun-img.jpg', 'description' => 'Destinasi wisata alam untuk pengembangan ekonomi daerah.'],
            ['title' => 'Infrastruktur Strategis', 'image' => 'images/jalan-tol-img.jpg', 'description' => 'Akses konektivitas yang mendukung investasi baru.'],
            ['title' => 'Kawasan Industri', 'image' => 'images/pg-ngadirejo-img.jpeg', 'description' => 'Peluang pengembangan industri terintegrasi di wilayah Kediri.'],
        ];

        $popupItems = PopupSetting::query()
            ->renderable()
            ->ordered()
            ->get();

        $popupFingerprint = $popupItems->isNotEmpty()
            ? md5($popupItems->map(fn (PopupSetting $item): string => $item->id.'|'.$item->updated_at?->timestamp)->implode(';'))
            : null;

        return $this->renderPublic('public.home', [
            'latestNews' => $latestNews,
            'services' => $services,
            'investmentCards' => $investmentCards,
            'popupItems' => $popupItems,
            'popupFingerprint' => $popupFingerprint,
        ]);
    }
}
