<?php

namespace Database\Seeders;

use App\Models\SocialMedia;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SocialMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SocialMedia::create([
            'name' => 'Facebook',
            'ord' => 1,
            'ord_footer' => 1,
            'image' => 'fab fa-facebook',
            'image_type' => 'icon',
            'url_link' => 'https://www.facebook.com',
            'user_added' => 1,
            'is_active' => true,
            ]);
        SocialMedia::create([
            'name' => 'Twitter',
            'ord' => 2,
            'ord_footer' => 2,
            'image' => 'fab fa-twitter',
            'image_type' => 'icon',
            'url_link' => 'https://www.twitter.com',
            'user_added' => 1,
            'is_active' => true,
            ]);
        SocialMedia::create([
            'name' => 'Instagram',
            'ord' => 3,
            'ord_footer' => 3,
            'image' => 'fab fa-instagram',
            'image_type' => 'icon',
            'url_link' => 'https://www.instagram.com',
            'user_added' => 1,
            'is_active' => true,
            ]);
        SocialMedia::create([
            'name' => 'LinkedIn',
            'ord' => 4,
            'ord_footer' => 4,
            'image' => 'fab fa-linkedin',
            'image_type' => 'icon',
            'url_link' => 'https://www.linkedin.com',
            'user_added' => 1,
            'is_active' => true,
            ]);
        SocialMedia::create([
            'name' => 'YouTube',
            'ord' => 5,
            'ord_footer' => 5,
            'image' => 'fab fa-youtube',
            'image_type' => 'icon',
            'url_link' => 'https://www.youtube.com',
            'user_added' => 1,
            'is_active' => true,
            ]);
        SocialMedia::create([
            'name' => 'WhatsApp',
            'ord' => 6,
            'ord_footer' => 6,
            'image' => 'fab fa-whatsapp',
            'image_type' => 'icon',
            'url_link' => 'https://www.whatsapp.com',
            'user_added' => 1,
            'is_active' => true,
            ]);
    }
}
