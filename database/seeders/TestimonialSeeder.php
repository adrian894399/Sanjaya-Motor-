<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'customer_name' => 'Rizky Pratama',
                'unit_name' => 'Honda Vario 160 ABS',
                'rating' => 5,
                'quote' => 'Ambil Vario 160 di Showroom Sanjaya Motor Bandung, kondisi bodi dan mesin benar-benar masih segar dengan kilometer rendah. Surat BPKB dan faktur langsung dicek bersama sebelum transaksi.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'customer_name' => 'Siti Rahma',
                'unit_name' => 'Honda Scoopy Prestige',
                'rating' => 5,
                'quote' => 'Pelayanannya ramah dan tidak bertele-tele. Saya bisa cek unit dan test ride langsung di halaman showroom sebelum memutuskan beli. Ada garansi mesin 30 hari jadi terasa jauh lebih tenang.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'customer_name' => 'Dedi Kurniawan',
                'unit_name' => 'Yamaha NMAX 155 Connected',
                'rating' => 5,
                'quote' => 'Tukar tambah motor lama ke NMAX 155 prosesnya cepat sekali. Motor lama saya dinilai wajar secara transparan dan transaksi langsung beres di hari yang sama. Sangat direkomendasikan!',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $item) {
            Testimonial::query()->updateOrCreate(
                [
                    'customer_name' => $item['customer_name'],
                    'unit_name' => $item['unit_name'],
                ],
                $item
            );
        }
    }
}
