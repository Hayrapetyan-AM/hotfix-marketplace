<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => UserRole::Admin,
        ]);

        $categories = [
            ['name' => 'Laravel', 'slug' => 'laravel', 'description' => 'Laravel PHP projects', 'sort_order' => 1],
            ['name' => 'React', 'slug' => 'react', 'description' => 'React and Next.js projects', 'sort_order' => 2],
            ['name' => 'Vue', 'slug' => 'vue', 'description' => 'Vue.js projects', 'sort_order' => 3],
            ['name' => 'HTML / CSS', 'slug' => 'html-css', 'description' => 'Static and landing pages', 'sort_order' => 4],
        ];

        foreach ($categories as $c) {
            Category::create(array_merge($c, ['is_active' => true]));
        }

        $laravel = Category::where('slug', 'laravel')->first();
        if ($laravel) {
            Project::create([
                'category_id' => $laravel->id,
                'title' => 'Starter SaaS Dashboard',
                'slug' => 'starter-saas-dashboard',
                'short_description' => 'A complete Laravel + Blade SaaS starter with auth, dashboard, and Stripe-ready structure.',
                'description' => "This project includes a modern dashboard layout, user authentication, role-based access, and a clean structure ready for Stripe integration. Perfect for launching a SaaS product quickly.\n\nAll code is well-commented and follows Laravel best practices.",
                'key_features' => ['Laravel 11', 'Blade + Tailwind', 'Authentication', 'Dashboard UI', 'Stripe-ready'],
                'tech_stack' => ['Laravel', 'PHP', 'Tailwind CSS', 'Alpine.js'],
                'preview_url' => 'https://laravel.com',
                'price' => 49.00,
                'version' => '1.0',
                'is_active' => true,
                'is_featured' => true,
            ]);
        }
    }
}
