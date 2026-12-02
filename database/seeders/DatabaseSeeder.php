<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database according to WikramaShop DOCX specifications.
     */
    public function run(): void
    {
        // 1. Users (Matching DOCX: Admin & Pembeli / Siswa)
        $admin = User::updateOrCreate(
            ['email' => 'admin@wikramashop.id'],
            [
                'name' => 'Administrator Toko Wikrama',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081198765432',
                'address' => 'Kantor Koperasi SMK Wikrama Bogor, Jl. Raya Wangun No. 21',
                'is_active' => true,
            ]
        );

        $radinka = User::updateOrCreate(
            ['email' => 'radinka@gmail.com'],
            [
                'name' => 'Radinka',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '081234567890',
                'address' => 'Jl. Raya Tajur No. 45, RT 02/RW 04, Bogor Timur, Kota Bogor',
                'is_active' => true,
            ]
        );

        $student = User::updateOrCreate(
            ['email' => 'ahmad@wikrama.sch.id'],
            [
                'name' => 'Ahmad Fakhri',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '085711223344',
                'address' => 'Perumahan Baranangsiang Indah Blok C2 No. 14, Bogor',
                'is_active' => true,
            ]
        );

        // 2. Categories (Matching DOCX: Seragam, Atribut, Produk Kewirausahaan PKK, Skincare)
        $catSkincare = Category::updateOrCreate(
            ['slug' => 'skincare-personal-care'],
            ['name' => 'Skincare & Personal Care', 'icon' => 'sparkles']
        );

        $catUniform = Category::updateOrCreate(
            ['slug' => 'seragam-atribut'],
            ['name' => 'Seragam & Atribut Sekolah', 'icon' => 'shirt']
        );

        $catPKK = Category::updateOrCreate(
            ['slug' => 'kewirausahaan-pkk'],
            ['name' => 'Produk Kreatif & Kewirausahaan (PKK)', 'icon' => 'cube']
        );

        $catMerch = Category::updateOrCreate(
            ['slug' => 'merchandise-wikrama'],
            ['name' => 'Merchandise & Belajar', 'icon' => 'gift']
        );

        // 3. Products (Matches exact products from DOCX screenshots + DFD Ninja Turbo example)
        $productsData = [
            // Exact item from DOCX Cart & Checkout screenshot: Acneplus Gentle Cleansing Gel 100g (Rp 47.900)
            [
                'category_id' => $catSkincare->id,
                'name' => 'Acneplus Gentle Cleansing Gel 100g',
                'description' => 'Pembersih wajah lembut pH seimbang khusus kulit berjerawat dan sensitif siswa, membersihkan pori tanpa membuat kering.',
                'price' => 47900,
                'stock' => 50,
                'image' => 'images/products/acneplus.webp',
            ],
            // Exact item from DOCX Home Page: Dazzle Me Muse
            [
                'category_id' => $catSkincare->id,
                'name' => 'Dazzle Me Muse Pressed Foundation',
                'description' => 'Bedak padat ringan tahan minyak hingga 12 jam, cocok untuk penampilan rapi sehari-hari di sekolah.',
                'price' => 45000,
                'stock' => 35,
                'image' => 'images/products/dazzle-me.webp',
            ],
            // Exact item from DOCX Home Page: Mugler Angel
            [
                'category_id' => $catSkincare->id,
                'name' => 'Mugler Angel Eau de Parfum Spray',
                'description' => 'Wewangian aroma segar tahan lama untuk kesegaran selama jam kegiatan belajar mengajar.',
                'price' => 185000,
                'stock' => 20,
                'image' => 'images/products/mugler-angel.webp',
            ],
            // Exact item from DOCX Home Page: Black Leather Shoulder Bag
            [
                'category_id' => $catMerch->id,
                'name' => 'Black Leather Shoulder Bag / Totebag Minimalis',
                'description' => 'Tas bahu fungsional muat laptop 14 inci dan map tugas sekolah, bahan kulit sintetis tebal tahan air.',
                'price' => 175000,
                'stock' => 25,
                'image' => 'images/products/leather-bag.webp',
            ],
            // Exact item from DOCX Home Page: Batik Cap Handmade
            [
                'category_id' => $catUniform->id,
                'name' => 'Batik Cap Handmade Khas Wikrama',
                'description' => 'Kain batik cap halus katun 90/70, adem dan tidak menerawang, motif resmi batik identitas SMK Wikrama Bogor.',
                'price' => 135000,
                'stock' => 40,
                'image' => 'images/products/batik-cap.webp',
            ],
            // Exact item explicitly named in DOCX DFD: "Data produk baru (contoh: Ninja Turbo)"
            [
                'category_id' => $catPKK->id,
                'name' => 'Ninja Turbo - Modul IoT & Mikrokontroler Karya Siswa',
                'description' => 'Perangkat inovatif mikrokontroler IoT untuk kendali otomatis karya siswa Jurusan PPLG dan TJKT SMK Wikrama Bogor.',
                'price' => 95000,
                'stock' => 30,
                'image' => 'images/products/ninja-turbo-iot.webp',
            ],
            // Additional popular Wikrama items
            [
                'category_id' => $catUniform->id,
                'name' => 'Batik Resmi SMK Wikrama Bogor (Lengan Panjang)',
                'description' => 'Seragam batik resmi siswa SMK Wikrama bahan katun primissima nyaman untuk dipakai upacara dan harian.',
                'price' => 145000,
                'stock' => 45,
                'image' => 'images/products/batik-resmi.webp',
            ],
            [
                'category_id' => $catMerch->id,
                'name' => 'Lanyard Resmi SMK Wikrama + Holder Kartu',
                'description' => 'Tali id card resmi berbahan nylon tebal dengan sablon presisi Wikrama Bogor.',
                'price' => 25000,
                'stock' => 150,
                'image' => 'images/products/lanyard-wikrama.webp',
            ],
            [
                'category_id' => $catMerch->id,
                'name' => 'Tumbler Stainless Steel Wikrama Eco-School 500ml',
                'description' => 'Botol minum ramah lingkungan penahan panas/dingin 12 jam, mendukung program Adiwiyata Wikrama.',
                'price' => 85000,
                'stock' => 60,
                'image' => 'images/products/tumbler-wikrama.webp',
            ],
        ];

        foreach ($productsData as $prod) {
            $created = Product::updateOrCreate(
                ['slug' => Str::slug($prod['name'])],
                [
                    'category_id' => $prod['category_id'],
                    'name' => $prod['name'],
                    'description' => $prod['description'],
                    'price' => $prod['price'],
                    'stock' => $prod['stock'],
                    'image' => $prod['image'],
                    'is_active' => true,
                ]
            );

            StockLog::create([
                'product_id' => $created->id,
                'type' => 'initial',
                'quantity_changed' => $prod['stock'],
                'stock_after' => $prod['stock'],
                'notes' => 'Stok awal katalog WikramaShop',
                'user_id' => $admin->id,
            ]);
        }

        // 4. Sample Order for Radinka (Matching exact DOCX screenshot "Radinka")
        $pAcneplus = Product::where('slug', 'acneplus-gentle-cleansing-gel-100g')->first();
        if ($pAcneplus) {
            $order = Order::updateOrCreate(
                ['order_number' => 'WKR-202611-0001'],
                [
                    'user_id' => $radinka->id,
                    'total_amount' => $pAcneplus->price * 1,
                    'pickup_method' => 'pickup_school',
                    'recipient_name' => $radinka->name,
                    'recipient_phone' => $radinka->phone,
                    'shipping_address' => $radinka->address,
                    'notes' => 'Tolong disiapkan untuk diambil di kasir saat istirahat pertama.',
                    'payment_method' => 'qris',
                    'status' => 'ready_for_pickup',
                    'paid_at' => now(),
                ]
            );

            OrderItem::updateOrCreate(
                [
                    'order_id' => $order->id,
                    'product_id' => $pAcneplus->id,
                ],
                [
                    'product_name' => $pAcneplus->name,
                    'price' => $pAcneplus->price,
                    'quantity' => 1,
                    'subtotal' => $pAcneplus->price * 1,
                ]
            );
        }
    }
}
