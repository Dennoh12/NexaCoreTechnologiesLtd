<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) return;

        $categories = ['Technology', 'Business', 'Design', 'Development'];
        $categoryModels = [];

        foreach ($categories as $name) {
            $categoryModels[$name] = BlogCategory::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name)]
            );
        }

        $posts = [
            [
                'title'    => '5 Reasons Every Business Needs a Professional Website in 2024',
                'excerpt'  => 'In today\'s digital age, a professional website is not just a luxury — it\'s a necessity for business growth.',
                'content'  => "# 5 Reasons Every Business Needs a Professional Website\n\nIn 2024, having a professional website is as essential as having a business card was in the 1990s. Here's why:\n\n## 1. First Impressions Matter\nYour website is often the first interaction potential customers have with your brand. A professional, well-designed site builds trust immediately.\n\n## 2. 24/7 Availability\nUnlike a physical store, your website works around the clock, allowing customers to learn about your services and make inquiries at any time.\n\n## 3. Reach a Wider Audience\nWith over 22 million internet users in Kenya alone, a website helps you reach customers you'd never meet in person.\n\n## 4. Compete with Larger Businesses\nA well-built website levels the playing field, allowing small businesses to compete with larger corporations.\n\n## 5. Data and Analytics\nWebsites provide valuable insights about your customers' behavior, helping you make informed business decisions.",
                'category' => 'Business',
                'tags'     => ['website', 'business', 'digital'],
            ],
            [
                'title'    => 'How M-Pesa Integration Can Boost Your Online Revenue',
                'excerpt'  => 'Learn how integrating M-Pesa payments into your digital platform can dramatically increase conversions.',
                'content'  => "# How M-Pesa Integration Can Boost Your Online Revenue\n\nM-Pesa has revolutionized payments in Kenya and East Africa. With over 30 million active users, integrating M-Pesa into your platform is a game-changer.\n\n## Why M-Pesa?\nMost Kenyans prefer mobile money over credit cards. By offering M-Pesa payments, you remove friction from the buying process.\n\n## Implementation Options\n- **STK Push**: Automatically prompt customers to pay from their phone\n- **Paybill**: Allow customers to initiate payment themselves\n- **C2B API**: Real-time payment confirmation for instant order processing\n\n## The Results\nBusinesses that integrate M-Pesa typically see a 40-60% increase in completed transactions.",
                'category' => 'Technology',
                'tags'     => ['mpesa', 'payments', 'ecommerce'],
            ],
            [
                'title'    => 'The Future of Mobile App Development: Trends to Watch in 2024',
                'excerpt'  => 'Cross-platform frameworks, AI integration, and super apps are shaping the mobile landscape.',
                'content'  => "# The Future of Mobile App Development\n\nThe mobile app landscape is evolving rapidly. Here are the key trends shaping development in 2024:\n\n## Cross-Platform Dominance\nReact Native and Flutter continue to mature, offering near-native performance with a single codebase. This reduces development costs by up to 40%.\n\n## AI-Powered Features\nApps that leverage AI for personalization, voice recognition, and predictive features are seeing much higher user retention rates.\n\n## Super Apps\nFollowing the success of M-Pesa, African super apps that combine multiple services are becoming increasingly popular.\n\n## Progressive Web Apps\nPWAs bridge the gap between web and mobile, offering app-like experiences without app store friction.",
                'category' => 'Development',
                'tags'     => ['mobile', 'apps', 'trends', 'development'],
            ],
        ];

        foreach ($posts as $postData) {
            $category = $categoryModels[$postData['category']];
            $title    = $postData['title'];
            $slug     = Str::slug($title);

            BlogPost::firstOrCreate(
                ['slug' => $slug],
                [
                    'author_id'    => $admin->id,
                    'category_id'  => $category->id,
                    'title'        => $title,
                    'slug'         => $slug,
                    'excerpt'      => $postData['excerpt'],
                    'content'      => $postData['content'],
                    'tags'         => $postData['tags'],
                    'status'       => 'published',
                    'published_at' => now()->subDays(rand(1, 30)),
                    'views'        => rand(10, 200),
                ]
            );
        }
    }
}
