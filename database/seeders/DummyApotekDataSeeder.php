<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyApotekDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add Map Embed
        $profile = \App\Models\CompanyProfile::first();
        if ($profile) {
            $profile->map_embed = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.6091242787!2d107.57311654316127!3d-6.903444341687889!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6398252477f%3A0x146a1f93d3e815b2!2sBandung%2C%20Bandung%20City%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1714539823055!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
            $profile->save();
        }

        // Add Testimonies
        \App\Models\CompanyTestimony::create([
            'name' => 'Budi Santoso',
            'content' => 'Pelayanan sangat ramah dan obatnya lengkap! Sangat merekomendasikan apotek ini.',
        ]);
        
        \App\Models\CompanyTestimony::create([
            'name' => 'Siti Aminah',
            'content' => 'Apotek langganan keluarga. Selalu buka saat dibutuhkan dan apotekernya sangat membantu menjelaskan resep dokter.',
        ]);

        \App\Models\CompanyTestimony::create([
            'name' => 'Andi Wijaya',
            'content' => 'Harga terjangkau dan tempatnya sangat bersih dan nyaman.',
        ]);
    }
}
