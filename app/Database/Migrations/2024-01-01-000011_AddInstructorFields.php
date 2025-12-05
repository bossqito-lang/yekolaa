<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddInstructorFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
                'after' => 'email'
            ],
            'location' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'phone'
            ],
            'specialization' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'bio'
            ],
            'experience_years' => [
                'type' => 'INT',
                'constraint' => 3,
                'null' => true,
                'after' => 'specialization'
            ],
            'website' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'experience_years'
            ],
            'linkedin_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'website'
            ],
            'twitter_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'linkedin_url'
            ],
            'github_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'twitter_url'
            ],
            'youtube_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'github_url'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', [
            'phone',
            'location',
            'specialization',
            'experience_years',
            'website',
            'linkedin_url',
            'twitter_url',
            'github_url',
            'youtube_url'
        ]);
    }
} 