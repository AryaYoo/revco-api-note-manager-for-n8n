<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@revco.id',
            'password' => bcrypt('password'), // password
        ]);
        
        $service = \App\Models\Service::create([
            'name' => 'Google Gemini API',
            'logo' => null
        ]);

        $credential = $service->credentials()->create([
            'client_id' => 'client-id-sample-encrypted',
            'client_secret' => 'client-secret-sample-encrypted',
            'auth_type' => 'API Key',
            'redirect_url' => null
        ]);

        $credential->endpoints()->createMany([
            [
                'name' => 'Generate Content',
                'url' => 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent',
                'method' => 'POST',
                'payload_sample' => ['contents' => [['parts' => [['text' => 'Hello']]]]]
            ],
            [
                'name' => 'List Models',
                'url' => 'https://generativelanguage.googleapis.com/v1beta/models',
                'method' => 'GET',
                'payload_sample' => null
            ]
        ]);
        
        $service2 = \App\Models\Service::create([
            'name' => 'N8N Webhook',
            'logo' => null
        ]);
        
        $cred2 = $service2->credentials()->create([
            'client_id' => 'webhook-user',
            'client_secret' => 'webhook-pass',
            'auth_type' => 'Basic Auth'
        ]);
        
        $cred2->endpoints()->create([
            'name' => 'Trigger Workflow',
            'url' => 'https://n8n.example.com/webhook/trigger',
            'method' => 'POST'
        ]);
    }
}
