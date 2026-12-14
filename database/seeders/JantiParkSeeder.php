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
                'pos_x' => 636,
                'pos_y' => 538,
                'description' => 'Pendopo joglo utama dekat loket masuk dan kolam dewasa, cocok untuk rombongan keluarga dan gathering.',
            ],
            [
                'name' => 'Pendopo Sadewa',
                'slug' => 'pendopo-sadewa',
                'type' => 'reservable',
                'category' => 'pendopo',
                'pos_x' => 572,
                'pos_y' => 444,
                'description' => 'Pendopo teduh di teras tengah timur dekat gedung serba guna dan area sewa ban.',
            ],
            [
                'name' => 'Pendopo Nakulo',
                'slug' => 'pendopo-nakulo',
                'type' => 'reservable',
                'category' => 'pendopo',
                'pos_x' => 275,
                'pos_y' => 258,
                'description' => 'Pendopo nyaman di sisi barat laut bersebelahan dengan masjid dan kawasan taman hijau.',
            ],
            [
                'name' => 'Lesehan Melati',
                'slug' => 'lesehan-melati',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 736,
                'pos_y' => 580,
                'description' => 'Saung lesehan keluarga di sisi selatan kolam renang dewasa.',
            ],
            [
                'name' => 'Lesehan Mawar',
                'slug' => 'lesehan-mawar',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 752,
                'pos_y' => 492,
                'description' => 'Saung lesehan menghadap langsung ke sisi utara kolam renang dewasa.',
            ],
            [
                'name' => 'Lesehan Kelapa',
                'slug' => 'lesehan-kelapa',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 608,
                'pos_y' => 540,
                'description' => 'Saung lesehan strategis di sisi timur arena outbond menuju pendopo utama.',
            ],
            [
                'name' => 'Lesehan Terompet',
                'slug' => 'lesehan-terompet',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 496,
                'pos_y' => 560,
                'description' => 'Saung lesehan di sisi selatan kolam renang anak dekat akses parkir.',
            ],
            [
                'name' => 'Lesehan Raflesia',
                'slug' => 'lesehan-raflesia',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 456,
                'pos_y' => 554,
                'description' => 'Saung lesehan keluarga di sudut barat daya kawasan kolam anak.',
            ],
            [
                'name' => 'Lesehan Edelweis',
                'slug' => 'lesehan-edelweis',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 476,
                'pos_y' => 526,
                'description' => 'Saung lesehan tepat di tepi selatan kolam renang anak untuk mengawasi anak bermain air.',
            ],
            [
                'name' => 'Lesehan Tulip',
                'slug' => 'lesehan-tulip',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 526,
                'pos_y' => 505,
                'description' => 'Saung lesehan di antara kolam renang anak dan arena outbond.',
            ],
            [
                'name' => 'Lesehan Lili',
                'slug' => 'lesehan-lili',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 558,
                'pos_y' => 470,
                'description' => 'Saung lesehan di sisi utara arena outbond dekat jalur utama tengah.',
            ],
            [
                'name' => 'Lesehan Matahari',
                'slug' => 'lesehan-matahari',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 418,
                'pos_y' => 444,
                'description' => 'Saung lesehan dekat sentra warung kuliner di sisi selatan danau taman.',
            ],
            [
                'name' => 'Lesehan Anggrek',
                'slug' => 'lesehan-anggrek',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 332,
                'pos_y' => 405,
                'description' => 'Saung lesehan asri di tepi barat daya danau taman tengah.',
            ],
            [
                'name' => 'Lesehan Lavender',
                'slug' => 'lesehan-lavender',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 276,
                'pos_y' => 368,
                'description' => 'Saung lesehan bernuansa tenang di tepi barat danau menuju masjid.',
            ],
            [
                'name' => 'Lesehan Putri Malu',
                'slug' => 'lesehan-putri-malu',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 282,
                'pos_y' => 224,
                'description' => 'Saung lesehan sisi barat laut di dekat kawasan taman hijau.',
            ],
            [
                'name' => 'Lesehan Kenanga',
                'slug' => 'lesehan-kenanga',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 312,
                'pos_y' => 232,
                'description' => 'Saung lesehan teduh di jalur penghubung kawasan utara dan pendopo barat.',
            ],
            [
                'name' => 'Lesehan Bugenvil',
                'slug' => 'lesehan-bugenvil',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 416,
                'pos_y' => 86,
                'description' => 'Deretan saung lesehan besar di sisi utara atas menghadap kolam atas.',
            ],
            [
                'name' => 'Lesehan Apung',
                'slug' => 'lesehan-apung',
                'type' => 'reservable',
                'category' => 'lesehan',
                'pos_x' => 442,
                'pos_y' => 240,
                'description' => 'Saung lesehan tepi air di antara kolam utara dan danau taman tengah.',
            ],
            [
                'name' => 'Area Gazebo Utara',
                'slug' => 'area-gazebo-utara',
                'type' => 'zone',
                'category' => 'gazebo',
                'pos_x' => 380,
                'pos_y' => 198,
                'polygon_points' => $this->serratedRectanglePolygon(332, 174, 96, 48, 16, 7),
                'description' => 'Zona deretan gazebo terbuka di taman utara. Bersifat bebas digunakan oleh pengunjung (siapa cepat dia dapat, tidak perlu reservasi).',
            ],
            [
                'name' => 'Area Gazebo Timur',
                'slug' => 'area-gazebo-timur',
                'type' => 'zone',
                'category' => 'gazebo',
                'pos_x' => 512,
                'pos_y' => 316,
                'polygon_points' => $this->serratedRectanglePolygon(480, 280, 64, 72, 16, 7),
                'description' => 'Zona gazebo santai di tepi timur danau taman. Bersifat bebas digunakan (siapa cepat dia dapat, tidak perlu reservasi).',
            ],
            [
                'name' => 'Masjid',
                'slug' => 'masjid',
                'type' => 'facility',
                'category' => 'masjid',
                'pos_x' => 256,
                'pos_y' => 298,
                'description' => 'Masjid wisata dilengkapi tempat wudhu bersih dan perlengkapan ibadah.',
            ],
            [
                'name' => 'Toilet Utara',
                'slug' => 'toilet-utara',
                'type' => 'facility',
                'category' => 'toilet',
                'pos_x' => 500,
                'pos_y' => 112,
                'description' => 'Fasilitas toilet dan kamar bilas di sisi utara dekat kolam atas dan area camp.',
            ],
            [
                'name' => 'Toilet Tengah',
                'slug' => 'toilet-tengah',
                'type' => 'facility',
                'category' => 'toilet',
                'pos_x' => 554,
                'pos_y' => 378,
                'description' => 'Fasilitas toilet umum dan kamar bilas utama di teras tengah dekat gedung serba guna.',
            ],
            [
                'name' => 'Toilet Selatan',
                'slug' => 'toilet-selatan',
                'type' => 'facility',
                'category' => 'toilet',
                'pos_x' => 822,
                'pos_y' => 478,
                'description' => 'Fasilitas toilet dan ruang bilas di sisi tenggara dekat kolam renang dewasa.',
            ],
            [
                'name' => 'Warung Kuliner Utama',
                'slug' => 'warung-kuliner-utama',
                'type' => 'facility',
                'category' => 'warung',
                'pos_x' => 450,
                'pos_y' => 446,
                'description' => 'Sentra warung makan, minuman segar, dan camilan khas Klaten di jalur tengah.',
            ],
            [
                'name' => 'Warung Area Kolam',
                'slug' => 'warung-area-kolam',
                'type' => 'facility',
                'category' => 'warung',
                'pos_x' => 334,
                'pos_y' => 266,
                'description' => 'Kios makanan ringan dan minuman dingin di sekitar kolam utara dan danau taman.',
            ],
            [
                'name' => 'Kolam Renang Dewasa',
                'slug' => 'kolam-renang-dewasa',
                'type' => 'facility',
                'category' => 'kolam-dewasa',
                'pos_x' => 744,
                'pos_y' => 534,
                'description' => 'Kolam renang utama bersumber mata air alami Janti yang jernih dan segar.',
            ],
            [
                'name' => 'Kolam Renang Anak',
                'slug' => 'kolam-renang-anak',
                'type' => 'facility',
                'category' => 'kolam-anak',
                'pos_x' => 482,
                'pos_y' => 488,
                'description' => 'Kolam renang dangkal ramah anak lengkap dengan wahana permainan air.',
            ],
            [
                'name' => 'Area Outbond',
                'slug' => 'area-outbond',
                'type' => 'facility',
                'category' => 'outbond',
                'pos_x' => 568,
                'pos_y' => 514,
                'description' => 'Arena wahana ketangkasan untuk kegiatan outbond sekolah maupun perusahaan.',
            ],
            [
                'name' => 'Area Camp',
                'slug' => 'area-camp',
                'type' => 'facility',
                'category' => 'camp',
                'pos_x' => 308,
                'pos_y' => 66,
                'description' => 'Bumi perkemahan hijau di sisi barat laut untuk kegiatan camping dan pramuka.',
            ],
            [
                'name' => 'Sewa Ban',
                'slug' => 'sewa-ban',
                'type' => 'facility',
                'category' => 'sewa-ban',
                'pos_x' => 600,
                'pos_y' => 456,
                'description' => 'Loket penyewaan ban renang, pelampung anak, dan perlengkapan berenang.',
            ],
            [
                'name' => 'Terapi Ikan',
                'slug' => 'terapi-ikan',
                'type' => 'facility',
                'category' => 'terapi-ikan',
                'pos_x' => 644,
                'pos_y' => 476,
                'description' => 'Kolam refleksi terapi ikan alami untuk relaksasi kaki pengunjung.',
            ],
            [
                'name' => 'Rescue',
                'slug' => 'rescue',
                'type' => 'facility',
                'category' => 'rescue',
                'pos_x' => 642,
                'pos_y' => 590,
                'description' => 'Pos siaga keselamatan kolam (lifeguard) dan pertolongan pertama P3K.',
            ],
            [
                'name' => 'Smoking Area',
                'slug' => 'smoking-area',
                'type' => 'facility',
                'category' => 'smoking-area',
                'pos_x' => 406,
                'pos_y' => 286,
                'description' => 'Area khusus merokok terpisah dari zona kolam anak dan fasilitas ibadah.',
            ],
            [
                'name' => 'Gedung Serba Guna',
                'slug' => 'gedung-serba-guna',
                'type' => 'facility',
                'category' => 'gedung-serba-guna',
                'pos_x' => 536,
                'pos_y' => 422,
                'description' => 'Gedung aula serba guna untuk seminar, rapat besar, dan acara resmi.',
            ],
            [
                'name' => 'Area Parkir',
                'slug' => 'area-parkir',
                'type' => 'facility',
                'category' => 'parkir',
                'pos_x' => 512,
                'pos_y' => 622,
                'description' => 'Lahan parkir luas untuk sepeda motor, mobil pribadi, dan bus pariwisata.',
            ],
            [
                'name' => 'Loket Tiket Masuk',
                'slug' => 'loket-tiket-masuk',
                'type' => 'facility',
                'category' => 'loket-tiket',
                'pos_x' => 668,
                'pos_y' => 558,
                'description' => 'Gerbang utama pembelian tiket masuk dan pusat informasi pengunjung.',
            ],
            [
                'name' => 'Titik Kumpul',
                'slug' => 'titik-kumpul',
                'type' => 'facility',
                'category' => 'titik-kumpul',
                'pos_x' => 208,
                'pos_y' => 304,
                'description' => 'Area terbuka titik kumpul rombongan dan jalur evakuasi darurat.',
            ],
        ];

        Spot::query()->whereIn('slug', ['toilet', 'warung'])->delete();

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
                ['image_path' => 'assets/spots/lesehan-melati-1.jpg', 'caption' => 'Saung Lesehan Melati di tepi kolam renang dewasa', 'sort_order' => 1],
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
            ['code' => 'JP-LOKET-01', 'location_name' => 'Loket Tiket Masuk', 'pos_x' => 668, 'pos_y' => 558],
            ['code' => 'JP-MASJID-01', 'location_name' => 'Masjid Janti Park', 'pos_x' => 256, 'pos_y' => 298],
            ['code' => 'JP-KOLAM-01', 'location_name' => 'Kolam Renang Dewasa', 'pos_x' => 744, 'pos_y' => 534],
            ['code' => 'JP-PENDOPO-01', 'location_name' => 'Kawasan Pendopo Arjuna', 'pos_x' => 636, 'pos_y' => 538],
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
            ['code' => 'N01', 'label' => 'Loket Tiket Masuk', 'pos_x' => 668, 'pos_y' => 558],
            ['code' => 'N02', 'label' => 'Simpang Pendopo Arjuna', 'pos_x' => 636, 'pos_y' => 518],
            ['code' => 'N03', 'label' => 'Jalur Utara Kolam Dewasa', 'pos_x' => 744, 'pos_y' => 502],
            ['code' => 'N04', 'label' => 'Jalur Selatan Kolam Dewasa', 'pos_x' => 736, 'pos_y' => 574],
            ['code' => 'N05', 'label' => 'Simpang Terapi Ikan & Sewa Ban', 'pos_x' => 618, 'pos_y' => 466],
            ['code' => 'N06', 'label' => 'Simpang Outbond & Kolam Anak', 'pos_x' => 522, 'pos_y' => 466],
            ['code' => 'N07', 'label' => 'Simpang Warung & Lesehan Matahari', 'pos_x' => 444, 'pos_y' => 444],
            ['code' => 'N08', 'label' => 'Jalur Selatan Kolam Anak', 'pos_x' => 482, 'pos_y' => 540],
            ['code' => 'N09', 'label' => 'Simpang Gedung Serba Guna & Toilet', 'pos_x' => 544, 'pos_y' => 404],
            ['code' => 'N10', 'label' => 'Jalur Gazebo Timur', 'pos_x' => 504, 'pos_y' => 336],
            ['code' => 'N11', 'label' => 'Simpang Tengah Smoking Area', 'pos_x' => 412, 'pos_y' => 272],
            ['code' => 'N12', 'label' => 'Jalur Lesehan Barat & Danau', 'pos_x' => 316, 'pos_y' => 386],
            ['code' => 'N13', 'label' => 'Simpang Masjid & Pendopo Nakulo', 'pos_x' => 274, 'pos_y' => 294],
            ['code' => 'N14', 'label' => 'Jalur Gazebo Utara & Kolam Atas', 'pos_x' => 378, 'pos_y' => 198],
            ['code' => 'N15', 'label' => 'Gerbang Area Camp & Bugenvil', 'pos_x' => 348, 'pos_y' => 96],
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
            ['N01', 'N03'],
            ['N01', 'N04'],
            ['N03', 'N04'],
            ['N02', 'N05'],
            ['N02', 'N06'],
            ['N05', 'N06'],
            ['N05', 'N09'],
            ['N06', 'N07'],
            ['N06', 'N08'],
            ['N07', 'N08'],
            ['N07', 'N09'],
            ['N07', 'N12'],
            ['N09', 'N10'],
            ['N10', 'N11'],
            ['N11', 'N13'],
            ['N11', 'N14'],
            ['N12', 'N13'],
            ['N13', 'N14'],
            ['N14', 'N15'],
        ];

        PathEdge::query()->delete();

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
