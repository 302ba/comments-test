<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run()
    {
        $model = model('App\Models\Comment');

        $existing = $model->countAll();
        if ($existing > 0) {
            echo "Skipping seed: comments table already has {$existing} records.\n";
            return;
        }

        $comments = [
            [
                'name' => 'user1@example.com',
                'text' => 'Comment from user1',
                'date' => '2026-05-12 10:00:00',
            ],
            [
                'name' => 'user2@test.org',
                'text' => 'Comment from user2',
                'date' => '2026-05-12 10:30:10',
            ],
            [
                'name' => 'user3@demo.net',
                'text' => 'Comment from user3',
                'date' => '2026-05-12 11:00:01',
            ],
            [
                'name' => 'user4@test.net',
                'text' => 'Comment from user4',
                'date' => '2026-05-12 12:00:01',
            ],
        ];

        foreach ($comments as $row) {
            $model->insert($row);
        }

        echo "Seeded " . count($comments) . " comments successfully.\n";
    }
}
