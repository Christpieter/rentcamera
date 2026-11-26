<?php
namespace Database\Seeders;
use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder {
    public function run(): void {
        $data = [
            'kamera' => [
                ['Sony A7 III', 3, 350000, 'Mirrorless full-frame 24MP, video 4K, autofocus cepat.'],
                ['Canon EOS R6', 2, 400000, 'Full-frame 20MP dengan stabilisasi body, cocok foto dan video.'],
                ['Sony A7S III', 2, 500000, 'Spesialis low-light dan video 4K 120p.'],
                ['Fujifilm X-T4', 2, 300000, 'APS-C dengan warna film simulation khas Fujifilm.'],
                ['Panasonic GH5', 2, 280000, 'Micro 4/3 untuk video 4K 60p, tahan rekaman panjang.'],
                ['Blackmagic Pocket 6K', 1, 550000, 'Kamera sinema 6K dengan format RAW.'],
            ],
            'lighting' => [
                ['Aputure 300D', 4, 150000, 'LED COB 300W daylight, output kuat untuk set film.'],
                ['Godox SL60W', 5, 80000, 'LED 60W daylight, ringan untuk interview dan produk.'],
                ['Aputure Amaran 200x', 3, 120000, 'LED bi-color 200W, suhu warna bisa diatur.'],
                ['Godox AD600 Pro', 2, 200000, 'Flash studio portable 600Ws dengan baterai.'],
                ['Nanlite PavoTube 30C', 6, 60000, 'Tube light RGB untuk aksen dan efek warna.'],
                ['Softbox 120cm', 4, 40000, 'Softbox besar untuk cahaya lembut merata.'],
            ],
            'lensa' => [
                ['Sigma 24-70mm f/2.8', 3, 120000, 'Zoom standar bukaan konstan f/2.8.'],
                ['Sony 85mm f/1.8', 2, 100000, 'Lensa portrait dengan bokeh halus.'],
                ['Sony 24-105mm f/4 G', 2, 130000, 'Zoom serbaguna untuk event dan travel.'],
                ['Canon RF 50mm f/1.8', 3, 70000, 'Lensa fix ringan, bagus untuk low-light.'],
                ['Sigma 35mm f/1.4 Art', 2, 110000, 'Lensa fix tajam untuk street dan dokumenter.'],
                ['Tamron 70-180mm f/2.8', 2, 140000, 'Tele zoom bukaan lebar untuk olahraga dan panggung.'],
            ],
            'tripod' => [
                ['Manfrotto 055 Tripod', 6, 50000, 'Tripod foto kokoh dengan kolom tengah bisa diputar.'],
                ['Manfrotto 504X Video Tripod', 3, 120000, 'Tripod video dengan fluid head halus.'],
                ['Sirui ET-2204', 4, 60000, 'Tripod carbon ringan untuk perjalanan.'],
                ['Monopod Manfrotto XPRO', 4, 35000, 'Monopod ringkas untuk bergerak cepat.'],
                ['Joby GorillaPod', 5, 25000, 'Tripod mini fleksibel untuk vlog.'],
                ['Slider 80cm', 3, 80000, 'Slider kamera untuk gerakan sinematik.'],
            ],
            'grip' => [
                ['C-Stand + Boom', 8, 40000, 'Stand baja dengan lengan boom untuk lampu dan flag.'],
                ['Sandbag 10kg', 12, 10000, 'Pemberat stand agar aman di lokasi.'],
                ['Apple Box Set', 4, 30000, 'Set kotak kayu untuk pengganjal dan tinggi tambahan.'],
                ['Flag Kit 18x24', 4, 35000, 'Set flag pengatur arah dan bayangan cahaya.'],
                ['Magic Arm + Super Clamp', 6, 25000, 'Lengan fleksibel untuk memasang kamera atau lampu kecil.'],
                ['Reflector 5-in-1 110cm', 6, 20000, 'Reflektor lipat putih, perak, emas, hitam, dan diffuser.'],
            ],
        ];
        foreach ($data as $cat => $items) {
            foreach ($items as [$n, $s, $p, $d]) {
                $e = Equipment::firstOrCreate(['name' => $n], ['category' => $cat, 'stock' => $s, 'price_per_day' => $p, 'description' => $d]);
                if (! $e->description) $e->update(['description' => $d]);
            }
        }
    }
}
