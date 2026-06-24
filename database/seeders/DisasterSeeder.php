<?php

namespace Database\Seeders;

use App\Models\Point;
use App\Models\Polyline;
use App\Models\Polygon;
use Illuminate\Database\Seeder;

class DisasterSeeder extends Seeder
{
    public function run(): void
    {
        Polygon::truncate();
        Polyline::truncate();
        Point::truncate();

        // === KECAMATAN FLOOD HAZARD ZONES (Polygons) ===
        $kecamatan = [
            ['name' => 'Kec. Laweyan - Zona Bahaya Banjir', 'desc' => 'Luas area bahaya banjir: 624 Ha. Kecamatan dengan risiko banjir sedang.', 'coords' => [[110.778, -7.558], [110.790, -7.555], [110.798, -7.565], [110.785, -7.572], [110.778, -7.558]]],
            ['name' => 'Kec. Serengan - Zona Bahaya Banjir', 'desc' => 'Luas area bahaya banjir: 280 Ha. Kecamatan dengan risiko banjir rendah.', 'coords' => [[110.810, -7.575], [110.822, -7.572], [110.828, -7.580], [110.815, -7.585], [110.810, -7.575]]],
            ['name' => 'Kec. Pasar Kliwon - Zona Bahaya Banjir', 'desc' => 'Luas area bahaya banjir: 457 Ha. Kecamatan dengan risiko banjir sedang-tinggi.', 'coords' => [[110.830, -7.570], [110.840, -7.565], [110.845, -7.578], [110.835, -7.585], [110.830, -7.570]]],
            ['name' => 'Kec. Jebres - Zona Bahaya Banjir', 'desc' => 'Luas area bahaya banjir: 439 Ha. Kecamatan dengan risiko banjir sedang.', 'coords' => [[110.835, -7.555], [110.848, -7.550], [110.855, -7.562], [110.842, -7.570], [110.835, -7.555]]],
            ['name' => 'Kec. Banjarsari - Zona Bahaya Banjir', 'desc' => 'Luas area bahaya banjir: 1,183 Ha. Kecamatan dengan risiko banjir TERTINGGI. Area terluas dan terpadat.', 'coords' => [[110.800, -7.540], [110.815, -7.535], [110.828, -7.542], [110.825, -7.555], [110.810, -7.558], [110.800, -7.540]]],
        ];

        foreach ($kecamatan as $k) {
            Polygon::create([
                'name' => $k['name'],
                'description' => $k['desc'],
                'geometry' => ['type' => 'Polygon', 'coordinates' => [$k['coords']]],
                'properties' => ['category' => 'Bahaya Banjir', 'color' => '#ff4444'],
            ]);
        }

        // === SUNGAI BENGawan SOLO (Polyline) ===
        Polyline::create([
            'name' => 'Sungai Bengawan Solo',
            'description' => 'Sungai utama yang melintasi Kota Surakarta. Sumber utama risiko banjir saat musim hujan. Panjang di area kota: ~13 km.',
            'geometry' => ['type' => 'LineString', 'coordinates' => [
                [110.825, -7.530], [110.828, -7.540], [110.832, -7.548],
                [110.835, -7.555], [110.840, -7.565], [110.842, -7.575],
                [110.845, -7.585], [110.842, -7.595]
            ]],
            'properties' => ['category' => 'Sungai', 'color' => '#1e90ff'],
        ]);

        // === DISASTER EVENT POINTS ===
        $events = [
            ['name' => 'Banjir Pasar Kliwon 2024', 'desc' => 'Kejadian: 15 Feb 2024. Ketinggian air: 80-120 cm. 200+ KK terdampak.', 'lat' => -7.578, 'lng' => 110.838],
            ['name' => 'Banjir Jebres 2024', 'desc' => 'Kejadian: 2 Mar 2024. Ketinggian air: 50-100 cm. 150 KK terdampak.', 'lat' => -7.560, 'lng' => 110.845],
            ['name' => 'Banjir Banjarsari 2025', 'desc' => 'Kejadian: 10 Jan 2025. Ketinggian air: 100-150 cm. 350+ KK terdampak. Banjir terparah tahun ini.', 'lat' => -7.545, 'lng' => 110.818],
            ['name' => 'Tanah Longsor Laweyan', 'desc' => 'Kejadian: 22 Des 2024. Longsor di bantaran sungai. 5 rumah rusak.', 'lat' => -7.562, 'lng' => 110.785],
            ['name' => 'Banjir Serengan 2025', 'desc' => 'Kejadian: 5 Feb 2025. Ketinggian air: 40-80 cm. 80 KK terdampak.', 'lat' => -7.580, 'lng' => 110.818],
            ['name' => 'Posko Pengungsian Banjarsari', 'desc' => 'LOKASI POSKO: Gedung Serbaguna Banjarsari. Kapasitas: 500 orang.', 'lat' => -7.542, 'lng' => 110.812],
            ['name' => 'Posko Pengungsian Jebres', 'desc' => 'LOKASI POSKO: GOR Jebres. Kapasitas: 300 orang. Tersedia dapur umum.', 'lat' => -7.558, 'lng' => 110.840],
            ['name' => 'Posko Pengungsian Pasar Kliwon', 'desc' => 'LOKASI POSKO: Balai Kelurahan. Kapasitas: 200 orang.', 'lat' => -7.575, 'lng' => 110.835],
        ];

        foreach ($events as $ev) {
            Point::create([
                'name' => $ev['name'],
                'description' => $ev['desc'],
                'geometry' => ['type' => 'Point', 'coordinates' => [$ev['lng'], $ev['lat']]],
                'properties' => ['category' => str_contains($ev['name'], 'Posko') ? 'Posko Pengungsian' : 'Kejadian Bencana'],
            ]);
        }

        echo "✅ Data seeded: " . Point::count() . " points, " . Polyline::count() . " polylines, " . Polygon::count() . " polygons.\n";
    }
}

