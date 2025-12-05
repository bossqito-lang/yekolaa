<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSectionIdToLessons extends Migration
{
    public function up()
    {
        $this->forge->addColumn('lessons', [
            'section_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'course_id',
                'comment' => 'Section/chapter this lesson belongs to',
            ],
        ]);

        // Add foreign key
        $this->forge->addForeignKey('section_id', 'course_sections', 'id', 'CASCADE', 'SET NULL', 'lessons');
    }

    public function down()
    {
        // Remove foreign key first
        $this->db->query('ALTER TABLE lessons DROP FOREIGN KEY lessons_section_id_foreign');
        
        // Remove column
        $this->forge->dropColumn('lessons', 'section_id');
    }
}
