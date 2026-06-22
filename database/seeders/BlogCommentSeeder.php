<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogCommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BlogComment::truncate();

        $blogIds = Blog::pluck('id')->toArray();

        if (empty($blogIds)) {
            $blogIds = [1, 2, 3];
        }

        $comments = [
            [
                'blog_id' => $blogIds[0],
                'parent_id' => null,
                'name' => 'Douglas Lyphe',
                'email' => 'douglas.lyphe@example.com',
                'phone' => '+1-555-0101',
                'subject' => 'Great Article!',
                'comment' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Omnis temporibus eaque repudiandae rem veniam quos iste cupiditate, perspiciatis itaque nesciunt quae impedit necessitatibus nostrum recusandae ea laboriosam doloremque repellat hic.',
                'is_approved' => true,
                'user_ip' => '192.168.1.100',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'blog_id' => $blogIds[0],
                'parent_id' => null,
                'name' => 'Lance Bogrol',
                'email' => 'lance.bogrol@example.com',
                'phone' => '+1-555-0102',
                'subject' => 'Very Informative',
                'comment' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tenetur recusandae dolorem maiores minima ipsa! Suscipit vitae officia sequi ipsam voluptates laborum ea fugiat ad vero repellendus corrupti accusantium eligendi porro.',
                'is_approved' => true,
                'user_ip' => '192.168.1.101',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'blog_id' => $blogIds[0],
                'parent_id' => null,
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@example.com',
                'phone' => '+1-555-0103',
                'subject' => 'Reply to Douglas',
                'comment' => 'I completely agree with Douglas. This article provided excellent insights into the topic.',
                'is_approved' => true,
                'user_ip' => '192.168.1.102',
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ],
            [
                'blog_id' => $blogIds[1] ?? $blogIds[0],
                'parent_id' => null,
                'name' => 'Michael Chen',
                'email' => 'michael.chen@example.com',
                'phone' => '+1-555-0104',
                'subject' => 'Helpful Tips',
                'comment' => 'The tips mentioned in this blog post are very practical and easy to implement. Thanks for sharing!',
                'is_approved' => true,
                'user_ip' => '192.168.1.103',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'blog_id' => $blogIds[1] ?? $blogIds[0],
                'parent_id' => null,
                'name' => 'Emma Wilson',
                'email' => 'emma.wilson@example.com',
                'phone' => null,
                'subject' => null,
                'comment' => 'Looking forward to more content like this. The writing style is engaging and informative.',
                'is_approved' => false,
                'user_ip' => '192.168.1.104',
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'blog_id' => $blogIds[2] ?? $blogIds[0],
                'parent_id' => null,
                'name' => 'Alex Rodriguez',
                'email' => 'alex.rodriguez@example.com',
                'phone' => '+1-555-0105',
                'subject' => 'Technical Question',
                'comment' => 'Could you provide more details about the technical aspects mentioned in section 3?',
                'is_approved' => true,
                'user_ip' => '192.168.1.105',
                'created_at' => now()->subWeek(),
                'updated_at' => now()->subWeek(),
            ],
            [
                'blog_id' => $blogIds[2] ?? $blogIds[0],
                'parent_id' => null,
                'name' => 'Admin Support',
                'email' => 'admin@example.com',
                'phone' => null,
                'subject' => 'Re: Technical Question',
                'comment' => 'We\'ll be publishing a follow-up article next week that covers the technical details you asked about. Stay tuned!',
                'is_approved' => true,
                'user_ip' => '192.168.1.106',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
        ];

        foreach ($comments as $comment) {
            BlogComment::create($comment);
        }

    }
}
