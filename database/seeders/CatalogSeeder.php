<?php

namespace Database\Seeders;

use App\Models\BikeModel;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Motor', 'slug' => 'motor', 'icon' => 'engine', 'description' => 'Cilindros, pistones, juntas, válvulas y embragues de alto rendimiento.', 'sort_order' => 1],
            ['name' => 'Transmisión', 'slug' => 'transmision', 'icon' => 'cog', 'description' => 'Kits de transmisión, cadenas reforzadas, piñones y coronas.', 'sort_order' => 2],
            ['name' => 'Frenos', 'slug' => 'frenos', 'icon' => 'disc', 'description' => 'Pastillas, zapatas, discos ventilados y bombas de freno.', 'sort_order' => 3],
            ['name' => 'Sistema Eléctrico', 'slug' => 'sistema-electrico', 'icon' => 'bolt', 'description' => 'Estatores, CDI, reguladores, baterías de gel y ópticas LED.', 'sort_order' => 4],
            ['name' => 'Plásticos / Carenados', 'slug' => 'plasticos-carenados', 'icon' => 'shield', 'description' => 'Cachas, guardabarros, frentes y kits de carrocería originales.', 'sort_order' => 5],
            ['name' => 'Cubiertas', 'slug' => 'cubiertas', 'icon' => 'circle', 'description' => 'Neumáticos urbanos, deportivos y cámaras reforzadas.', 'sort_order' => 6],
            ['name' => 'Lubricantes', 'slug' => 'lubricantes', 'icon' => 'droplet', 'description' => 'Aceites sintéticos, semi-sintéticos 4T y lubricantes de cadena.', 'sort_order' => 7],
        ])->mapWithKeys(fn (array $cat) => [
            $cat['slug'] => Category::updateOrCreate(['slug' => $cat['slug']], $cat),
        ]);

        $brands = collect([
            ['name' => 'Honda', 'slug' => 'honda', 'country' => 'Japón'],
            ['name' => 'Yamaha', 'slug' => 'yamaha', 'country' => 'Japón'],
            ['name' => 'Motomel', 'slug' => 'motomel', 'country' => 'Argentina'],
            ['name' => 'Zanella', 'slug' => 'zanella', 'country' => 'Argentina'],
            ['name' => 'Bajaj', 'slug' => 'bajaj', 'country' => 'India'],
        ])->mapWithKeys(fn (array $brand) => [
            $brand['slug'] => Brand::updateOrCreate(['slug' => $brand['slug']], $brand),
        ]);

        $models = collect([
            ['brand' => 'honda', 'name' => 'Wave 110S', 'slug' => 'honda-wave-110s', 'displacement_cc' => 110, 'year_from' => 2017, 'year_to' => 2026],
            ['brand' => 'honda', 'name' => 'CG 150 Titan', 'slug' => 'honda-cg-150-titan', 'displacement_cc' => 150, 'year_from' => 2014, 'year_to' => 2026],
            ['brand' => 'yamaha', 'name' => 'YBR 125', 'slug' => 'yamaha-ybr-125', 'displacement_cc' => 125, 'year_from' => 2012, 'year_to' => 2025],
            ['brand' => 'motomel', 'name' => 'Blitz 110', 'slug' => 'motomel-blitz-110', 'displacement_cc' => 110, 'year_from' => 2016, 'year_to' => 2026],
            ['brand' => 'zanella', 'name' => 'ZB 110', 'slug' => 'zanella-zb-110', 'displacement_cc' => 110, 'year_from' => 2015, 'year_to' => 2026],
            ['brand' => 'bajaj', 'name' => 'Rouser NS200', 'slug' => 'bajaj-rouser-ns200', 'displacement_cc' => 200, 'year_from' => 2016, 'year_to' => 2026],
        ])->mapWithKeys(fn (array $m) => [
            $m['slug'] => BikeModel::updateOrCreate(
                ['slug' => $m['slug']],
                [
                    'brand_id' => $brands[$m['brand']]->id,
                    'name' => $m['name'],
                    'displacement_cc' => $m['displacement_cc'],
                    'year_from' => $m['year_from'],
                    'year_to' => $m['year_to'],
                ]
            ),
        ]);

        $products = [
            [
                'category' => 'motor',
                'sku' => 'MIA-MOT-001',
                'oem_code' => '12100-KWW-740',
                'name' => 'Kit Cilindro Completo Honda Wave 110S',
                'slug' => 'kit-cilindro-honda-wave-110s',
                'description' => 'Cilindro rectificado de precisión, pistón, aros RIK, perno y juego de juntas superior.',
                'quality' => 'original',
                'retail_price' => 68500,
                'wholesale_price' => 52900,
                'wholesale_min_qty' => 3,
                'stock' => 24,
                'is_featured' => true,
                'models' => ['honda-wave-110s'],
            ],
            [
                'category' => 'transmision',
                'sku' => 'MIA-TRA-002',
                'oem_code' => '41201-KVS-900',
                'name' => 'Kit Transmisión Reforzado CG 150 Titan (428H)',
                'slug' => 'kit-transmision-cg-150-titan',
                'description' => 'Corona 43T, piñón 16T acero SAE 1045 y cadena 428H con O-ring de alta durabilidad.',
                'quality' => 'original',
                'retail_price' => 42900,
                'wholesale_price' => 33500,
                'wholesale_min_qty' => 4,
                'stock' => 35,
                'is_featured' => true,
                'models' => ['honda-cg-150-titan'],
            ],
            [
                'category' => 'frenos',
                'sku' => 'MIA-FRE-003',
                'oem_code' => '5VL-F5805-00',
                'name' => 'Pastillas de Freno Sinterizadas Delanteras',
                'slug' => 'pastillas-freno-sinterizadas',
                'description' => 'Compuesto sinterizado de alta fricción térmica para frenado agresivo en ciudad y ruta.',
                'quality' => 'alternativo',
                'retail_price' => 14800,
                'wholesale_price' => 10900,
                'wholesale_min_qty' => 6,
                'stock' => 60,
                'is_featured' => true,
                'models' => ['yamaha-ybr-125', 'honda-cg-150-titan', 'bajaj-rouser-ns200'],
            ],
            [
                'category' => 'sistema-electrico',
                'sku' => 'MIA-ELE-004',
                'oem_code' => '31120-KWB-601',
                'name' => 'Estator 8 Bobinas + Captor 110cc Universal',
                'slug' => 'estator-8-bobinas-110cc',
                'description' => 'Bobinado de cobre de alta temperatura con ficha sellada y captor incluido.',
                'quality' => 'alternativo',
                'retail_price' => 27400,
                'wholesale_price' => 20800,
                'wholesale_min_qty' => 3,
                'stock' => 19,
                'is_featured' => false,
                'models' => ['motomel-blitz-110', 'zanella-zb-110', 'honda-wave-110s'],
            ],
            [
                'category' => 'plasticos-carenados',
                'sku' => 'MIA-PLA-005',
                'oem_code' => '64300-K92-N00',
                'name' => 'Kit Cachas Completas Negro Brillante Wave 110S',
                'slug' => 'kit-cachas-wave-110s-negro',
                'description' => 'Plásticos ABS virgen de encastre exacto con acabado laca UV resistente a impactos.',
                'quality' => 'alternativo',
                'retail_price' => 94000,
                'wholesale_price' => 74500,
                'wholesale_min_qty' => 2,
                'stock' => 8,
                'is_featured' => true,
                'models' => ['honda-wave-110s'],
            ],
            [
                'category' => 'cubiertas',
                'sku' => 'MIA-CUB-006',
                'oem_code' => 'TIRE-90-90-18',
                'name' => 'Cubierta Pirelli Super City 90/90-18 Tubeless',
                'slug' => 'cubierta-pirelli-90-90-18',
                'description' => 'Máximo agarre en seco y mojado, carcasa reforzada para uso intensivo.',
                'quality' => 'original',
                'retail_price' => 89500,
                'wholesale_price' => 72000,
                'wholesale_min_qty' => 3,
                'stock' => 14,
                'is_featured' => true,
                'models' => ['honda-cg-150-titan', 'yamaha-ybr-125'],
            ],
            [
                'category' => 'lubricantes',
                'sku' => 'MIA-LUB-007',
                'oem_code' => 'MOTUL-5100-10W40',
                'name' => 'Aceite Motul 5100 10W-40 Semi-Sintético 4T (1L)',
                'slug' => 'aceite-motul-5100-10w40',
                'description' => 'Tecnología Ester. Protección superior para caja de cambios y embrague húmedo.',
                'quality' => 'original',
                'retail_price' => 18900,
                'wholesale_price' => 14600,
                'wholesale_min_qty' => 6,
                'stock' => 85,
                'is_featured' => true,
                'models' => ['honda-wave-110s', 'honda-cg-150-titan', 'yamaha-ybr-125', 'motomel-blitz-110', 'zanella-zb-110', 'bajaj-rouser-ns200'],
            ],
            [
                'category' => 'motor',
                'sku' => 'MIA-MOT-008',
                'oem_code' => 'JL551007',
                'name' => 'Kit Embrague Completo Bajaj Rouser NS200',
                'slug' => 'kit-embrague-bajaj-rouser-ns200',
                'description' => 'Discos de fricción Kevlar, separadores de acero y resortes reforzados.',
                'quality' => 'original',
                'retail_price' => 54200,
                'wholesale_price' => 42500,
                'wholesale_min_qty' => 3,
                'stock' => 11,
                'is_featured' => false,
                'models' => ['bajaj-rouser-ns200'],
            ],
            [
                'category' => 'transmision',
                'sku' => 'MIA-TRA-009',
                'oem_code' => '428-110-BLITZ',
                'name' => 'Kit Transmisión 110cc Completo (14T/35T)',
                'slug' => 'kit-transmision-110cc-completo',
                'description' => 'Compatible con Motomel Blitz 110 y Zanella ZB 110. Acero templado.',
                'quality' => 'alternativo',
                'retail_price' => 23500,
                'wholesale_price' => 17800,
                'wholesale_min_qty' => 5,
                'stock' => 42,
                'is_featured' => false,
                'models' => ['motomel-blitz-110', 'zanella-zb-110'],
            ],
            [
                'category' => 'sistema-electrico',
                'sku' => 'MIA-ELE-010',
                'oem_code' => 'BAT-GEL-12V5A',
                'name' => 'Batería Gel 12V 5Ah Libre Mantenimiento',
                'slug' => 'bateria-gel-12v-5ah',
                'description' => 'Alta corriente de arranque en frío, sellada de fábrica lista para instalar.',
                'quality' => 'alternativo',
                'retail_price' => 34800,
                'wholesale_price' => 26900,
                'wholesale_min_qty' => 4,
                'stock' => 27,
                'is_featured' => false,
                'models' => ['honda-wave-110s', 'motomel-blitz-110', 'zanella-zb-110', 'yamaha-ybr-125'],
            ],
        ];

        foreach ($products as $item) {
            $modelSlugs = $item['models'];
            unset($item['models'], $item['category']);

            $categorySlug = match (substr($item['sku'], 4, 3)) {
                'MOT' => 'motor',
                'TRA' => 'transmision',
                'FRE' => 'frenos',
                'ELE' => 'sistema-electrico',
                'PLA' => 'plasticos-carenados',
                'CUB' => 'cubiertas',
                default => 'lubricantes',
            };

            $product = Product::updateOrCreate(
                ['sku' => $item['sku']],
                array_merge($item, ['category_id' => $categories[$categorySlug]->id])
            );

            $modelIds = collect($modelSlugs)
                ->map(fn (string $slug) => $models[$slug]->id)
                ->all();

            $product->bikeModels()->sync($modelIds);
        }
    }
}
