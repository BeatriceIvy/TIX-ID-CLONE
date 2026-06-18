<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TixIdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Movie::truncate();
        Cinema::truncate();
        Schedule::truncate();

        // 1. Seed Data Film Lengkap untuk memenuhi Grid View (Solusi Komplain Carousel)
        $movies = [
            [
                'title' => 'COLONY',
                'poster' => 'film1.webp', // Menggunakan URL placeholder estetik sementara
                'genre' => 'Sci-Fi / Thriller / Mystery',
                'director' => 'Yeon Sang-ho',
                'synopsis' => 'Di sebuah fasilitas penelitian terisolasi, sebuah eksperimen rahasia berujung fatal ketika spesies hasil mutasi baru berhasil meloloskan diri. Di bawah arahan sutradara Lee Chang-hee, film sci-fi thriller ini mengikuti perjuangan sekelompok ilmuwan dan penyintas yang terjebak di dalam kompleks. Mereka harus berpacu dengan waktu untuk bertahan hidup sekaligus menghentikan ancaman koloni makhluk tersebut sebelum menyebar ke dunia luar.',
                'duration' => 112,
                'rating' => 9,
                'age' => 'PG-13'
            ],
            [
                'title' => 'MONSTER PABRIK RAMBUT',
                'poster' => 'film2.webp',
                'genre' => 'Horror / Psychological / Drama',
                'director' => 'Edwin',
                'synopsis' => 'Mengambil latar di sebuah pabrik pembuat rambut palsu (wig) yang tampak biasa, sebuah teror mistis yang kelam perlahan mulai merayap. Para pekerja di pabrik tersebut satu per satu mengalami kejadian aneh dan histeria massal yang mengerikan. Karya horor psikologis dari sutradara Edwin ini menghadirkan atmosfer mencekam tentang eksploitasi, rahasia kelam tempat kerja, dan kutukan yang mewujud secara fisik.',
                'duration' => 107,
                'rating' => 8,
                'age' => 'R'
            ],
            [
                'title' => 'SEKAWAN LIMO 2',
                'poster' => 'film3.webp',
                'genre' => 'Comedy / Horror / Adventure',
                'director' => 'Bayu Skak',
                'synopsis' => 'Kelanjutan kisah komedi-horor dari Bagas dan kawan-kawannya. Setelah mengira teror mistis pendakian mereka telah usai, sebuah urusan yang belum terselesaikan memaksa mereka kembali menghadapi misteri di Gunung Klawih. Dengan bumbu mitos lokal yang kental dan kekocakan khas garapan Bayu Skak, mereka harus kembali bertahan hidup dari kejaran makhluk halus sambil menjaga kekompakan kelompok agar tidak melanggar pantangan.',
                'duration' => 115,
                'rating' => 9.5,
                'age' => 'PG-13'
            ],
            [
                'title' => 'CHILDREN OF HEAVEN',
                'poster' => 'film4.webp',
                'genre' => 'Drama / Family',
                'director' => 'Hanung Bramantyo',
                'synopsis' => 'Adaptasi lokal dari mahakarya legendaris. Cerita berfokus pada sepasang kakak beradik dari keluarga kurang mampu di pinggiran kota. Ketika sang adik kehilangan satu-satunya sepatu sekolah miliknya, sang kakak yang merasa bersalah berjanji untuk menyembunyikan hal tersebut dari orang tua mereka. Mereka terpaksa bergantian memakai sepatu yang sama untuk sekolah, hingga sang kakak melihat kesempatan untuk memenangkan sepasang sepatu baru melalui lomba lari maraton antar-sekolah.',
                'duration' => 95,
                'rating' => 9,
                'age' => 'G'
            ],
            [
                'title' => 'BADUT GENDONG',
                'poster' => 'film5.webp',
                'genre' => 'Action / Horror / Thriller',
                'director' => 'Charles Ghozali',
                'synopsis' => 'Sebuah film aksi-horor yang intens garapan Charles Gozali. Kisahnya mengikuti misteri di balik sosok entitas mistis berwujud badut gendong yang kerap muncul di pinggiran kota, membawa petaka dan teror berdarah bagi siapa saja yang mengusiknya. Ketika sebuah keluarga terjebak dalam lingkaran kutukan ini, mereka harus mengungkap trauma masa lalu dan melakukan perlawanan brutal demi menyelamatkan nyawa mereka.',
                'duration' => 120,
                'rating' => 7,
                'age' => 'R'
            ],
            [
                'title' => 'NOBODY LOVES KAY',
                'poster' => 'film6.webp',
                'genre' => 'Drama / Youth / Esports',
                'director' => 'Bernadus Raka',
                'synopsis' => 'Mengangkat realita keras di balik gemerlapnya dunia esports. Film ini mengikuti perjalanan Kay, seorang remaja berbakat yang bermimpi menjadi pro player Mobile Legends papan atas. Namun, jalan menuju pro-scene penuh dengan konflik internal, tekanan mental, pengorbanan ego, hingga hubungan interpersonal yang merenggang dengan orang-orang terdekatnya. Sebuah drama masa muda yang jujur dan emosional tentang ambisi dan kesepian.',
                'duration' => 102,
                'rating' => 8.5,
                'age' => 'R'
            ],
            [
                'title' => 'MASTERS OF THE UNIVERSE',
                'poster' => 'film7.webp',
                'genre' => 'Action / Adventure / Fantasy / Sci-Fi',
                'director' => 'Travis Knight',
                'synopsis' => 'Sebuah epik aksi-fantasi Hollywood yang menghidupkan kembali petualangan ikonik di Planet Eternia. Pangeran Adam yang tampak biasa harus menggunakan Power Sword ajaibnya untuk bertransformasi menjadi He-Man, ksatria terkuat di alam semesta. Bersama sekutunya, ia harus berdiri di garis depan untuk mempertahankan kastil Grayskull dari serangan Skeletor yang ingin menguasai seluruh jagat raya.',
                'duration' => 126,
                'rating' => 8,
                'age' => 'PG-13'
            ],
            [
                'title' => 'SEMUA AKAN BAIK - BAIK SAJA',
                'poster' => 'film8.webp',
                'genre' => 'Drama / Family / Melodrama',
                'director' => 'Baim Wong',
                'synopsis' => 'Sebuah drama keluarga yang menyentuh hati tentang rapuhnya sebuah hubungan dan kekuatan untuk memaafkan. Di tengah terjangan badai konflik rumah tangga, krisis finansial, dan rahasia masa lalu yang perlahan terbongkar, sebuah keluarga dipaksa untuk bertahan dan saling merangkul. Film ini menggambarkan perjuangan emosional yang intim untuk menemukan kembali arti rumah dan pembuktian bahwa pada akhirnya, semua akan baik-baik saja.',
                'duration' => 105,
                'rating' => 9,
                'age' => 'PG'
            ]
        ];

        $insertedMovies = [];
        foreach ($movies as $movie) {
            $insertedMovies[] = Movie::create($movie);
        }

        // 2. Seed Data Bioskop (Solusi Komplain Peta Terpisah)
        $cinema1 = Cinema::create([
            'name' => 'XXI Grand Salatiga Mall',
            'address' => 'Jl. Jend. Sudirman No.12, Sidomukti, Kota Salatiga',
            'latitude' => -7.330500,
            'longitude' => 110.508400,
        ]);

        $cinema2 = Cinema::create([
            'name' => 'TIX Theater Kampus UIN',
            'address' => 'Jl. Lingkar Selatan KM. 2, Pulutan, Sidorejo, Kota Salatiga',
            'latitude' => -7.346300,
            'longitude' => 110.502600,
        ]);

        // 3. Seed Jadwal Multi-Hari (Solusi Komplain Tidak Bisa Booking H+)
        foreach ($insertedMovies as $movie) {
            // Kita generate jadwal otomatis untuk Hari Ini (H), Besok (H+1), dan Lusa (H+2)
            for ($i = 0; $i < 3; $i++) {
                Schedule::create([
                    'movie_id' => $movie->id,
                    'cinema_id' => $cinema1->id,
                    'show_date' => Carbon::today()->addDays($i)->format('Y-m-d'),
                    'show_time' => '13:00:00',
                    'price' => 35000,
                ]);

                Schedule::create([
                    'movie_id' => $movie->id,
                    'cinema_id' => $cinema2->id,
                    'show_date' => Carbon::today()->addDays($i)->format('Y-m-d'),
                    'show_time' => '18:30:00',
                    'price' => 40000,
                ]);
            }
        }
    }
}
