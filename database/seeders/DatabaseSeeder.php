<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Video;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Music', 'slug' => 'music'],
            ['name' => 'Gaming', 'slug' => 'gaming'],
            ['name' => 'Education', 'slug' => 'education'],
            ['name' => 'Sports', 'slug' => 'sports'],
            ['name' => 'Entertainment', 'slug' => 'entertainment'],
            ['name' => 'Technology', 'slug' => 'technology'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $videoData = [
            ['title' => 'Amazing Sunset Timelapse', 'slug' => 'amazing-sunset-timelapse', 'description' => 'Beautiful 4K timelapse of sunset over the ocean.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/sunset/320/180', 'duration' => '2:35', 'category_id' => 1],
            ['title' => 'Top 10 Gaming Moments', 'slug' => 'top-10-gaming-moments', 'description' => 'The most epic gaming moments of 2024.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/gaming/320/180', 'duration' => '8:12', 'category_id' => 2],
            ['title' => 'Learn Laravel in 1 Hour', 'slug' => 'learn-laravel-in-1-hour', 'description' => 'Complete beginner tutorial for Laravel PHP framework.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/laravel/320/180', 'duration' => '60:00', 'category_id' => 3],
            ['title' => 'Best Goals of the Season', 'slug' => 'best-goals-of-the-season', 'description' => 'Incredible goals from around the world.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/sports/320/180', 'duration' => '5:45', 'category_id' => 4],
            ['title' => 'Funny Cat Compilation', 'slug' => 'funny-cat-compilation', 'description' => 'The funniest cats on the internet.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/cats/320/180', 'duration' => '3:20', 'category_id' => 5],
            ['title' => 'iPhone 20 Review', 'slug' => 'iphone-20-review', 'description' => 'In-depth review of the latest iPhone.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/iphone/320/180', 'duration' => '12:30', 'category_id' => 6],
            ['title' => 'Piano Relaxation Music', 'slug' => 'piano-relaxation-music', 'description' => 'Calm piano music for relaxation.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/piano/320/180', 'duration' => '30:00', 'category_id' => 1],
            ['title' => 'Minecraft Speedrun World Record', 'slug' => 'minecraft-speedrun', 'description' => 'Incredible speedrun of Minecraft.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/minecraft/320/180', 'duration' => '15:22', 'category_id' => 2],
            ['title' => 'Python for Beginners', 'slug' => 'python-for-beginners', 'description' => 'Start your coding journey with Python.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/python/320/180', 'duration' => '45:00', 'category_id' => 3],
            ['title' => 'Basketball Highlights 2024', 'slug' => 'basketball-highlights-2024', 'description' => 'Best NBA plays of the year.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/nba/320/180', 'duration' => '7:15', 'category_id' => 4],
            ['title' => 'Movie Trailer: Adventure Awaits', 'slug' => 'movie-trailer-adventure-awaits', 'description' => 'Coming soon to theaters.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/movie/320/180', 'duration' => '2:10', 'category_id' => 5],
            ['title' => 'AI Explained Simply', 'slug' => 'ai-explained-simply', 'description' => 'Understanding artificial intelligence.', 'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4', 'thumbnail_url' => 'https://picsum.photos/seed/ai/320/180', 'duration' => '10:00', 'category_id' => 6],
        ];

        foreach ($videoData as $data) {
            Video::create($data);
        }
    }
}
