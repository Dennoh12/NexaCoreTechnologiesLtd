<?php

namespace Database\Seeders;

use App\Models\PortfolioItem;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title'           => 'Kilimall E-commerce Platform',
                'category'        => 'Web Development',
                'client_name'     => 'Kilimall Kenya',
                'description'     => 'A full-featured e-commerce platform with M-Pesa integration, inventory management, and multi-vendor support.',
                'technologies'    => ['Laravel', 'Vue.js', 'MySQL', 'Redis', 'M-Pesa'],
                'live_url'        => 'https://kilimall.co.ke',
                'completion_date' => now()->subMonths(3)->format('Y-m-d'),
                'is_featured'     => true,
            ],
            [
                'title'           => 'Equity Bank Mobile App',
                'category'        => 'Mobile Development',
                'client_name'     => 'Equity Bank',
                'description'     => 'A React Native mobile banking app serving over 500,000 customers with real-time transactions and biometric authentication.',
                'technologies'    => ['React Native', 'Node.js', 'PostgreSQL', 'AWS'],
                'completion_date' => now()->subMonths(6)->format('Y-m-d'),
                'is_featured'     => true,
            ],
            [
                'title'           => 'Jumia Logistics Dashboard',
                'category'        => 'Web Development',
                'client_name'     => 'Jumia Kenya',
                'description'     => 'A real-time logistics management dashboard tracking deliveries across 47 counties in Kenya.',
                'technologies'    => ['Laravel', 'React', 'WebSockets', 'Google Maps API'],
                'completion_date' => now()->subMonths(8)->format('Y-m-d'),
                'is_featured'     => false,
            ],
            [
                'title'           => 'NHIF Member Portal',
                'category'        => 'Web Development',
                'client_name'     => 'NHIF',
                'description'     => 'A self-service portal allowing NHIF members to check coverage, make claims, and update beneficiary information.',
                'technologies'    => ['Laravel', 'Alpine.js', 'MySQL', 'Tailwind CSS'],
                'completion_date' => now()->subMonths(12)->format('Y-m-d'),
                'is_featured'     => false,
            ],
            [
                'title'           => 'KenGen IoT Monitoring System',
                'category'        => 'IoT & Cloud',
                'client_name'     => 'KenGen',
                'description'     => 'An IoT-based monitoring system for geothermal power plants, providing real-time data visualization and alerts.',
                'technologies'    => ['Python', 'Node.js', 'InfluxDB', 'Grafana', 'AWS IoT'],
                'completion_date' => now()->subMonths(5)->format('Y-m-d'),
                'is_featured'     => true,
            ],
            [
                'title'           => 'Twiga Foods Farmer App',
                'category'        => 'Mobile Development',
                'client_name'     => 'Twiga Foods',
                'description'     => 'A Flutter app connecting farmers to Twiga\'s supply chain, enabling direct orders and payment via M-Pesa.',
                'technologies'    => ['Flutter', 'Dart', 'Firebase', 'M-Pesa'],
                'completion_date' => now()->subMonths(4)->format('Y-m-d'),
                'is_featured'     => false,
            ],
        ];

        foreach ($items as $item) {
            PortfolioItem::firstOrCreate(['title' => $item['title']], $item);
        }
    }
}
