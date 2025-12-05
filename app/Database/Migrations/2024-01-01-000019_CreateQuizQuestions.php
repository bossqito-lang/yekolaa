<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQuizQuestions extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'quiz_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'question_text' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'question_type' => [
                'type' => 'ENUM',
                'constraint' => ['multiple_choice', 'true_false', 'short_answer', 'essay'],
                'default' => 'multiple_choice',
            ],
            'points' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'default' => 1.00,
                'comment' => 'Points for this question',
            ],
            'options' => [
                'type' => 'JSON',
                'null' => true,
                'comment' => 'JSON array of answer options for multiple choice',
            ],
            'correct_answer' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'Correct answer or answers (JSON for multiple)',
            ],
            'explanation' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'Explanation of the correct answer',
            ],
            'question_order' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'comment' => 'Order of question within quiz',
            ],
            'is_required' => [
                'type' => 'BOOLEAN',
                'default' => true,
                'comment' => 'Whether question is required to pass',
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['draft', 'published', 'archived'],
                'default' => 'draft',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => false,
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => false,
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('quiz_id');
        $this->forge->addKey('question_order');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('quiz_id', 'quizzes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('quiz_questions');
    }

    public function down()
    {
        $this->forge->dropTable('quiz_questions');
    }
}
