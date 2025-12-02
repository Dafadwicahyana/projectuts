<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function jadwal()
    {
        $jadwal = [
            ['tanggal' => '12 Des 2025', 'tim1' => 'RRQ', 'tim2' => 'ONIC', 'jam' => '18:00'],
            ['tanggal' => '13 Des 2025', 'tim1' => 'EVOS', 'tim2' => 'Bigetron', 'jam' => '20:00'],
            ['tanggal' => '14 Des 2025', 'tim1' => 'Aura', 'tim2' => 'Alter Ego', 'jam' => '19:00'],
        ];

        return view('jadwal', compact('jadwal'));
    }

    public function tim()
    {
        $tim = [
            ['nama' => 'RRQ', 'kota' => 'Jakarta', 'logo' => '/images/rrq.png'],
            ['nama' => 'ONIC', 'kota' => 'Jakarta', 'logo' => '/images/onic.png'],
            ['nama' => 'EVOS', 'kota' => 'Jakarta', 'logo' => '/images/evos.png'],
            ['nama' => 'Bigetron', 'kota' => 'Jakarta', 'logo' => '/images/btr.png'],
        ];

        return view('tim', compact('tim'));
    }

    public function berita()
    {
        $berita = [
            [
                'id' => 1,
                'judul' => 'RRQ Juara Turnamen Besar!',
                'isi' => 'RRQ berhasil menjuarai MPL dengan pertarungan sengit.',
                'gambar' => '/images/rrq_juara.jpg',
                'tanggal' => '10 Des 2025'
            ],
            [
                'id' => 2,
                'judul' => 'ONIC Umumkan Roster Baru!',
                'isi' => 'ONIC merombak roster dengan masuknya dua pemain baru.',
                'gambar' => '/images/onic_roster.jpg',
                'tanggal' => '8 Des 2025'
            ],
            [
                'id' => 3,
                'judul' => 'EVOS Reborn Menang Beruntun!',
                'isi' => 'EVOS Reborn mencatat kemenangan beruntun sebanyak lima kali.',
                'gambar' => '/images/evos_win.jpg',
                'tanggal' => '7 Des 2025'
            ],
        ];

        return view('berita', compact('berita'));
    }

    public function beritaDetail($id)
    {
        $berita = [
            1 => [
                'judul' => 'RRQ Juara Turnamen Besar!',
                'isi' => 'RRQ memenangkan turnamen MPL dengan permainan luar biasa...',
                'gambar' => '/images/rrq_juara.jpg',
                'tanggal' => '10 Des 2025'
            ],
            2 => [
                'judul' => 'ONIC Umumkan Roster Baru!',
                'isi' => 'ONIC merilis dua pemain baru yang siap memperkuat musim depan...',
                'gambar' => '/images/onic_roster.jpg',
                'tanggal' => '8 Des 2025'
            ],
            3 => [
                'judul' => 'EVOS Reborn Menang Beruntun!',
                'isi' => 'EVOS tampil mengesankan dengan lima kemenangan berturut-turut...',
                'gambar' => '/images/evos_win.jpg',
                'tanggal' => '7 Des 2025'
            ],
        ];

        return view('berita-detail', [
            'data' => $berita[$id]
        ]);
    }
}
