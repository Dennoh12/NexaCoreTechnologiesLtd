<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'icon'              => '🌐',
                'title'             => 'Web Development',
                'short_description' => 'Custom websites and web applications built with modern technologies.',
                'description'       => 'We build scalable, performant websites and web applications tailored to your business needs. From landing pages to complex enterprise systems, we deliver quality.',
                'features'          => ['Custom Design', 'Responsive Layout', 'SEO Optimized', 'CMS Integration', 'API Development'],
                'is_active'         => true,
                'order'             => 1,
            ],
            [
                'icon'              => '📱',
                'title'             => 'Mobile App Development',
                'short_description' => 'Native and cross-platform mobile apps for iOS and Android.',
                'description'       => 'From concept to deployment, we create intuitive mobile applications that delight users. We work with React Native, Flutter, and native platforms.',
                'features'          => ['iOS & Android', 'Cross-platform', 'Offline Support', 'Push Notifications', 'App Store Deployment'],
                'is_active'         => true,
                'order'             => 2,
            ],
            [
                'icon'              => '🎨',
                'title'             => 'UI/UX Design',
                'short_description' => 'Beautiful, user-centered designs that convert visitors into customers.',
                'description'       => 'Our design team creates stunning interfaces with exceptional user experiences. We use industry-standard tools and user research to create designs that work.',
                'features'          => ['Wireframing', 'Prototyping', 'User Research', 'Brand Identity', 'Design Systems'],
                'is_active'         => true,
                'order'             => 3,
            ],
            [
                'icon'              => '☁️',
                'title'             => 'Cloud & DevOps',
                'short_description' => 'Cloud infrastructure setup, CI/CD pipelines, and server management.',
                'description'       => 'We help businesses migrate to the cloud and optimize their infrastructure. Our DevOps services ensure smooth deployments and high availability.',
                'features'          => ['AWS / GCP / Azure', 'CI/CD Pipelines', 'Docker & Kubernetes', 'Database Management', '24/7 Monitoring'],
                'is_active'         => true,
                'order'             => 4,
            ],
            [
                'icon'              => '🔒',
                'title'             => 'Cybersecurity',
                'short_description' => 'Protect your digital assets with comprehensive security solutions.',
                'description'       => 'We provide security audits, penetration testing, and implementation of security best practices to protect your business from cyber threats.',
                'features'          => ['Security Audits', 'Penetration Testing', 'SSL/TLS Setup', 'Firewall Configuration', 'Security Training'],
                'is_active'         => true,
                'order'             => 5,
            ],
            [
                'icon'              => '📊',
                'title'             => 'IT Consultancy',
                'short_description' => 'Strategic technology guidance to help your business grow and innovate.',
                'description'       => 'Our consultants bring years of experience to help you make smart technology decisions. We provide roadmaps, technical strategies, and implementation guidance.',
                'features'          => ['Technology Roadmap', 'Digital Transformation', 'System Architecture', 'Team Training', 'Tech Due Diligence'],
                'is_active'         => true,
                'order'             => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['title' => $service['title']],
                $service
            );
        }
    }
}
