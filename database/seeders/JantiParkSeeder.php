<?php

namespace Database\Seeders;

use App\Models\PathEdge;
use App\Models\PathNode;
use App\Models\QrCheckpoint;
use App\Models\Reservation;
use App\Models\Spot;
use App\Models\SpotPhoto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JantiParkSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $spots = $this->seedSpots();
            $this->seedSpotPhotos($spots);
            $this->seedReservations($spots);
            $this->seedQrCheckpoints();
            $nodes = $this->seedPathNodes();
            $this->seedPathEdges($nodes);
        });
    }

    /**
     * @return array<string, Spot>
     */
    private function seedSpots(): array
    {
        $definitions = [
            [
                'name' => 'Pendopo Arjuna',
                'slug' => 'pendopo-arjuna',
                'type' => 'reservable',
                'category' => 'pendopo',
                'pos_x' => 310,
                'pos_y' => 290,
                'description' => 'Pendopo joglo berkapasitas besar untuk rombongan keluarga, arisan, dan gathering.',
            ],
            [
                'name' => 'Pendopo Sadewa',
                'slug' => 'pendopo-sadewa',
                'type' => 'reservable',
                'category' => 'pendopo',
                'pos_x' => 380,
                'pos_y' => 250,
                'description' => 'Pendopo teduh di sisi tengah utara dengan sirkulasi udara sejuk dan akses mudah ke area taman.',
            ],
            [
                'name' => 'Pendopo Nakulo',
                'slug' => 'pendopo-nakulo',
                'type' => 'reservable',
                'category' => 'pendopo',
                'pos_x' => 450,
                'pos_y' => 290,
                'description' => 'Pendopo luas dekat jalur kuliner dan kawasan lesehan tengah untuk acara komunitas.',
            ],
            [
                'name' => 'Lesehan Melati',
                'slug' => 'lesehan-melati',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 220,
                'pos_y' => 360,
                'description' => 'Saung lesehan keluarga di sisi barat dengan suasana taman rindang.',
            ],
            [
                'name' => 'Lesehan Mawar',
                'slug' => 'lesehan-mawar',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 270,
                'pos_y' => 390,
                'description' => 'Saung lesehan nyaman di area taman bunga barat.',
            ],
            [
                'name' => 'Lesehan Kelapa',
                'slug' => 'lesehan-kelapa',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 325,
                'pos_y' => 375,
                'description' => 'Saung lesehan berteduh pepohonan kelapa dengan akses cepat menuju pendopo.',
            ],
            [
                'name' => 'Lesehan Terompet',
                'slug' => 'lesehan-terompet',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 205,
                'pos_y' => 430,
                'description' => 'Saung lesehan tenang di dekat jalur menuju masjid dan gedung serba guna.',
            ],
            [
                'name' => 'Lesehan Raflesia',
                'slug' => 'lesehan-raflesia',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 260,
                'pos_y' => 455,
                'description' => 'Saung lesehan berkapasitas sedang dengan lokasi strategis dekat masjid.',
            ],
            [
                'name' => 'Lesehan Edelweis',
                'slug' => 'lesehan-edelweis',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 320,
                'pos_y' => 445,
                'description' => 'Saung lesehan sejuk di jalur penghubung taman barat dan fasilitas umum.',
            ],
            [
                'name' => 'Lesehan Tulip',
                'slug' => 'lesehan-tulip',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 385,
                'pos_y' => 360,
                'description' => 'Saung lesehan keluarga di jantung kawasan taman Janti Park.',
            ],
            [
                'name' => 'Lesehan Lili',
                'slug' => 'lesehan-lili',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 440,
                'pos_y' => 375,
                'description' => 'Saung lesehan dekat area warung kuliner dan simpang jalur utama.',
            ],
            [
                'name' => 'Lesehan Matahari',
                'slug' => 'lesehan-matahari',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 505,
                'pos_y' => 215,
                'description' => 'Saung lesehan sisi utara yang menghadap area hijau terbuka.',
            ],
            [
                'name' => 'Lesehan Anggrek',
                'slug' => 'lesehan-anggrek',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 565,
                'pos_y' => 225,
                'description' => 'Saung lesehan asri di jalur menuju area gazebo utara.',
            ],
            [
                'name' => 'Lesehan Lavender',
                'slug' => 'lesehan-lavender',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 625,
                'pos_y' => 240,
                'description' => 'Saung lesehan bernuansa tenang di kawasan utara-timur taman.',
            ],
            [
                'name' => 'Lesehan Putri Malu',
                'slug' => 'lesehan-putri-malu',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 685,
                'pos_y' => 260,
                'description' => 'Saung lesehan keluarga dekat akses menuju area gazebo timur.',
            ],
            [
                'name' => 'Lesehan Kenanga',
                'slug' => 'lesehan-kenanga',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 535,
                'pos_y' => 310,
                'description' => 'Saung lesehan di area tengah yang mudah dijangkau dari kolam renang maupun warung.',
            ],
            [
                'name' => 'Lesehan Bugenvil',
                'slug' => 'lesehan-bugenvil',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 605,
                'pos_y' => 320,
                'description' => 'Saung lesehan teduh di dekat perlintasan menuju kawasan kolam utama.',
            ],
            [
                'name' => 'Lesehan Apung',
                'slug' => 'lesehan-apung',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 695,
                'pos_y' => 385,
                'description' => 'Saung lesehan di atas perairan tepi kolam dengan pemandangan langsung ke area air.',
            ],
            [
                'name' => 'Area Gazebo Utara',
                'slug' => 'area-gazebo-utara',
                'type' => 'zone',
                'category' => 'gazebo',
                'pos_x' => 600,
                'pos_y' => 120,
                'polygon_points' => $this->serratedRectanglePolygon(480, 75, 240, 90),
                'description' => 'Zona deretan gazebo terbuka di sisi utara. Bersifat bebas digunakan oleh pengunjung (siapa cepat dia dapat, tidak perlu reservasi).',
            ],
            [
                'name' => 'Area Gazebo Timur',
                'slug' => 'area-gazebo-timur',
                'type' => 'zone',
                'category' => 'gazebo',
                'pos_x' => 860,
                'pos_y' => 255,
                'polygon_points' => $this->serratedRectanglePolygon(780, 195, 160, 120),
                'description' => 'Zona gazebo santai di sisi timur dekat terapi ikan. Bersifat bebas digunakan (siapa cepat dia dapat, tidak perlu reservasi).',
            ],
            [
                'name' => 'Masjid',
                'slug' => 'masjid',
                'type' => 'facility',
                'category' => 'masjid',
                'pos_x' => 280,
                'pos_y' => 520,
                'description' => 'Masjid wisata dilengkapi tempat wudhu bersih dan perlengkapan ibadah.',
            ],
            [
                'name' => 'Toilet',
                'slug' => 'toilet',
                'type' => 'facility',
                'category' => 'toilet',
                'pos_x' => 410,
                'pos_y' => 505,
                'description' => 'Fasilitas toilet umum dan kamar bilas pengunjung di area tengah selatan.',
            ],
            [
                'name' => 'Warung',
                'slug' => 'warung',
                'type' => 'facility',
                'category' => 'warung',
                'pos_x' => 460,
                'pos_y' => 445,
                'description' => 'Sentra warung makan, minuman segar, dan camilan khas Klaten.',
            ],
            [
                'name' => 'Kolam Renang Dewasa',
                'slug' => 'kolam-renang-dewasa',
                'type' => 'facility',
                'category' => 'kolam-dewasa',
                'pos_x' => 620,
                'pos_y' => 460,
                'description' => 'Kolam renang utama bersumber mata air alami Janti yang jernih dan segar.',
            ],
            [
                'name' => 'Kolam Renang Anak',
                'slug' => 'kolam-renang-anak',
                'type' => 'facility',
                'category' => 'kolam-anak',
                'pos_x' => 760,
                'pos_y' => 515,
                'description' => 'Kolam renang dangkal ramah anak lengkap dengan wahana permainan air.',
            ],
            [
                'name' => 'Area Outbond',
                'slug' => 'area-outbond',
                'type' => 'facility',
                'category' => 'outbond',
                'pos_x' => 250,
                'pos_y' => 175,
                'description' => 'Lapangan dan wahana ketangkasan untuk kegiatan outbond sekolah maupun perusahaan.',
            ],
            [
                'name' => 'Area Camp',
                'slug' => 'area-camp',
                'type' => 'facility',
                'category' => 'camp',
                'pos_x' => 120,
                'pos_y' => 125,
                'description' => 'Bumi perkemahan hijau di sisi barat laut untuk kegiatan camping dan pramuka.',
            ],
            [
                'name' => 'Sewa Ban',
                'slug' => 'sewa-ban',
                'type' => 'facility',
                'category' => 'sewa-ban',
                'pos_x' => 555,
                'pos_y' => 525,
                'description' => 'Loket penyewaan ban renang, pelampung anak, dan perlengkapan berenang.',
            ],
            [
                'name' => 'Terapi Ikan',
                'slug' => 'terapi-ikan',
                'type' => 'facility',
                'category' => 'terapi-ikan',
                'pos_x' => 825,
                'pos_y' => 425,
                'description' => 'Kolam refleksi terapi ikan alami untuk relaksasi kaki pengunjung.',
            ],
            [
                'name' => 'Rescue',
                'slug' => 'rescue',
                'type' => 'facility',
                'category' => 'rescue',
                'pos_x' => 685,
                'pos_y' => 555,
                'description' => 'Pos siaga keselamatan kolam (lifeguard) dan pertolongan pertama P3K.',
            ],
            [
                'name' => 'Smoking Area',
                'slug' => 'smoking-area',
                'type' => 'facility',
                'category' => 'smoking-area',
                'pos_x' => 350,
                'pos_y' => 590,
                'description' => 'Area khusus merokok terpisah dari zona kolam anak dan fasilitas ibadah.',
            ],
            [
                'name' => 'Gedung Serba Guna',
                'slug' => 'gedung-serba-guna',
                'type' => 'facility',
                'category' => 'gedung-serba-guna',
                'pos_x' => 145,
                'pos_y' => 530,
                'description' => 'Gedung aula serba guna untuk seminar, rapat besar, dan acara resmi.',
            ],
            [
                'name' => 'Area Parkir',
                'slug' => 'area-parkir',
                'type' => 'facility',
                'category' => 'parkir',
                'pos_x' => 500,
                'pos_y' => 650,
                'description' => 'Lahan parkir luas untuk sepeda motor, mobil pribadi, dan bus pariwisata.',
            ],
            [
                'name' => 'Loket Tiket Masuk',
                'slug' => 'loket-tiket-masuk',
                'type' => 'facility',
                'category' => 'loket-tiket',
                'pos_x' => 500,
                'pos_y' => 585,
                'description' => 'Gerbang utama pembelian tiket masuk dan pusat informasi pengunjung.',
            ],
            [
                'name' => 'Titik Kumpul',
                'slug' => 'titik-kumpul',
                'type' => 'facility',
                'category' => 'titik-kumpul',
                'pos_x' => 585,
                'pos_y' => 625,
                'description' => 'Area terbuka titik kumpul rombongan dan jalur evakuasi darurat.',
            ],
        ];

        $spots = [];

        foreach ($definitions as $definition) {
            $spot = Spot::updateOrCreate(
                ['slug' => $definition['slug']],
                [
                    'name' => $definition['name'],
                    'type' => $definition['type'],
                    'category' => $definition['category'],
                    'pos_x' => $definition['pos_x'],
                    'pos_y' => $definition['pos_y'],
                    'polygon_points' => $definition['polygon_points'] ?? null,
                    'description' => $definition['description'],
                ],
            );

            $spots[$spot->slug] = $spot;
        }

        return $spots;
    }

    /**
     * @param  array<string, Spot>  $spots
     */
    private function seedSpotPhotos(array $spots): void
    {
        $photosBySlug = [
            'pendopo-arjuna' => [
                ['image_path' => 'assets/spots/pendopo-arjuna-1.jpg', 'caption' => 'Tampak depan Pendopo Arjuna yang luas dan teduh', 'sort_order' => 1],
                ['image_path' => 'assets/spots/pendopo-arjuna-2.jpg', 'caption' => 'Area dalam Pendopo Arjuna untuk rombongan keluarga', 'sort_order' => 2],
            ],
            'lesehan-melati' => [
                ['image_path' => 'assets/spots/lesehan-melati-1.jpg', 'caption' => 'Saung Lesehan Melati di tepi taman bunga', 'sort_order' => 1],
                ['image_path' => 'assets/spots/lesehan-melati-2.jpg', 'caption' => 'Area duduk santai Lesehan Melati', 'sort_order' => 2],
            ],
            'area-gazebo-utara' => [
                ['image_path' => 'assets/spots/area-gazebo-utara-1.jpg', 'caption' => 'Deretan gazebo terbuka di sisi utara Janti Park', 'sort_order' => 1],
                ['image_path' => 'assets/spots/area-gazebo-utara-2.jpg', 'caption' => 'Suasana santai di zona Gazebo Utara', 'sort_order' => 2],
            ],
            'masjid' => [
                ['image_path' => 'assets/spots/masjid-1.jpg', 'caption' => 'Fasad Masjid Janti Park yang bersih dan nyaman', 'sort_order' => 1],
                ['image_path' => 'assets/spots/masjid-2.jpg', 'caption' => 'Ruang ibadah utama dan serambi masjid', 'sort_order' => 2],
            ],
            'kolam-renang-dewasa' => [
                ['image_path' => 'assets/spots/kolam-renang-dewasa-1.jpg', 'caption' => 'Kolam Renang Dewasa dengan air jernih mata air Janti', 'sort_order' => 1],
                ['image_path' => 'assets/spots/kolam-renang-dewasa-2.jpg', 'caption' => 'Tepi kolam utama dan area istirahat perenang', 'sort_order' => 2],
            ],
        ];

        foreach ($photosBySlug as $slug => $photos) {
            foreach ($photos as $photo) {
                SpotPhoto::updateOrCreate(
                    [
                        'spot_id' => $spots[$slug]->id,
                        'image_path' => $photo['image_path'],
                    ],
                    [
                        'caption' => $photo['caption'],
                        'sort_order' => $photo['sort_order'],
                    ],
                );
            }
        }
    }

    /**
     * @param  array<string, Spot>  $spots
     */
    private function seedReservations(array $spots): void
    {
        $today = now()->toDateString();

        $reservations = [
            [
                'slug' => 'pendopo-arjuna',
                'guest_name' => 'Keluarga Besar Santoso',
                'status' => 'reserved',
            ],
            [
                'slug' => 'lesehan-melati',
                'guest_name' => 'Rombongan SDN 1 Janti',
                'status' => 'reserved',
            ],
            [
                'slug' => 'pendopo-sadewa',
                'guest_name' => 'Budi Prasetyo',
                'status' => 'cancelled',
            ],
        ];

        foreach ($reservations as $reservation) {
            $spotId = $spots[$reservation['slug']]->id;

            $existing = Reservation::query()
                ->where('spot_id', $spotId)
                ->whereDate('reservation_date', $today)
                ->where('guest_name', $reservation['guest_name'])
                ->first();

            if ($existing) {
                $existing->update(['status' => $reservation['status']]);

                continue;
            }

            Reservation::create([
                'spot_id' => $spotId,
                'reservation_date' => $today,
                'guest_name' => $reservation['guest_name'],
                'status' => $reservation['status'],
            ]);
        }
    }

    private function seedQrCheckpoints(): void
    {
        $checkpoints = [
            ['code' => 'JP-LOKET-01', 'location_name' => 'Loket Tiket Masuk', 'pos_x' => 500, 'pos_y' => 585],
            ['code' => 'JP-MASJID-01', 'location_name' => 'Masjid Janti Park', 'pos_x' => 280, 'pos_y' => 520],
            ['code' => 'JP-KOLAM-01', 'location_name' => 'Kolam Renang Dewasa', 'pos_x' => 620, 'pos_y' => 460],
            ['code' => 'JP-PENDOPO-01', 'location_name' => 'Kawasan Pendopo Arjuna', 'pos_x' => 310, 'pos_y' => 290],
        ];

        foreach ($checkpoints as $checkpoint) {
            QrCheckpoint::updateOrCreate(
                ['code' => $checkpoint['code']],
                [
                    'location_name' => $checkpoint['location_name'],
                    'pos_x' => $checkpoint['pos_x'],
                    'pos_y' => $checkpoint['pos_y'],
                ],
            );
        }
    }

    /**
     * @return array<string, PathNode>
     */
    private function seedPathNodes(): array
    {
        $definitions = [
            ['code' => 'N01', 'label' => 'Loket Tiket Masuk', 'pos_x' => 500, 'pos_y' => 585],
            ['code' => 'N02', 'label' => 'Simpang Utama Selatan', 'pos_x' => 480, 'pos_y' => 515],
            ['code' => 'N03', 'label' => 'Jalur Masjid & Gedung Serba Guna', 'pos_x' => 295, 'pos_y' => 515],
            ['code' => 'N04', 'label' => 'Jalur Lesehan Barat', 'pos_x' => 265, 'pos_y' => 415],
            ['code' => 'N05', 'label' => 'Simpang Pendopo', 'pos_x' => 365, 'pos_y' => 315],
            ['code' => 'N06', 'label' => 'Jalur Area Outbond', 'pos_x' => 255, 'pos_y' => 225],
            ['code' => 'N07', 'label' => 'Gerbang Area Camp', 'pos_x' => 155, 'pos_y' => 145],
            ['code' => 'N08', 'label' => 'Simpang Tengah Warung', 'pos_x' => 490, 'pos_y' => 410],
            ['code' => 'N09', 'label' => 'Jalur Lesehan Tengah', 'pos_x' => 560, 'pos_y' => 295],
            ['code' => 'N10', 'label' => 'Akses Gazebo Utara', 'pos_x' => 600, 'pos_y' => 185],
            ['code' => 'N11', 'label' => 'Akses Gazebo Timur', 'pos_x' => 755, 'pos_y' => 265],
            ['code' => 'N12', 'label' => 'Tepi Kolam Renang Dewasa', 'pos_x' => 615, 'pos_y' => 450],
            ['code' => 'N13', 'label' => 'Jalur Terapi Ikan & Lesehan Apung', 'pos_x' => 755, 'pos_y' => 405],
            ['code' => 'N14', 'label' => 'Tepi Kolam Renang Anak', 'pos_x' => 720, 'pos_y' => 520],
        ];

        $nodes = [];

        foreach ($definitions as $definition) {
            $node = PathNode::updateOrCreate(
                ['code' => $definition['code']],
                [
                    'label' => $definition['label'],
                    'pos_x' => $definition['pos_x'],
                    'pos_y' => $definition['pos_y'],
                ],
            );

            $nodes[$node->code] = $node;
        }

        return $nodes;
    }

    /**
     * @param  array<string, PathNode>  $nodes
     */
    private function seedPathEdges(array $nodes): void
    {
        $connections = [
            ['N01', 'N02'],
            ['N02', 'N03'],
            ['N02', 'N08'],
            ['N02', 'N12'],
            ['N03', 'N04'],
            ['N04', 'N05'],
            ['N04', 'N08'],
            ['N05', 'N06'],
            ['N05', 'N08'],
            ['N05', 'N09'],
            ['N06', 'N07'],
            ['N08', 'N09'],
            ['N08', 'N12'],
            ['N09', 'N10'],
            ['N09', 'N11'],
            ['N10', 'N11'],
            ['N11', 'N13'],
            ['N12', 'N13'],
            ['N12', 'N14'],
            ['N13', 'N14'],
        ];

        foreach ($connections as [$fromCode, $toCode]) {
            PathEdge::updateOrCreate(
                [
                    'from_node_id' => $nodes[$fromCode]->id,
                    'to_node_id' => $nodes[$toCode]->id,
                ],
                [
                    'is_bidirectional' => true,
                ],
            );
        }
    }

    // Generates clockwise SVG polygon points with zig-zag teeth along top and bottom edges.
    private function serratedRectanglePolygon(int $x, int $y, int $width, int $height, int $step = 20, int $tooth = 10): string
    {
        $steps = intdiv($width, $step);
        $points = [];

        for ($i = 0; $i <= $steps; $i++) {
            $px = $x + ($i * $step);
            $py = $i % 2 === 1 ? $y : $y + $tooth;
            $points[] = "{$px},{$py}";
        }

        for ($i = $steps; $i >= 0; $i--) {
            $px = $x + ($i * $step);
            $py = $i % 2 === 1 ? $y + $height : $y + $height - $tooth;
            $points[] = "{$px},{$py}";
        }

        return implode(' ', $points);
    }
}
