<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQualityAssurance extends Migration
{
    public function up()
    {
        // Course Quality Reviews table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'course_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'reviewer_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'review_type' => [
                'type' => 'ENUM',
                'constraint' => ['initial', 'periodic', 'complaint', 'update'],
                'default' => 'initial',
            ],
            'content_quality_score' => [
                'type' => 'DECIMAL',
                'constraint' => '3,1',
                'null' => true,
            ],
            'video_quality_score' => [
                'type' => 'DECIMAL',
                'constraint' => '3,1',
                'null' => true,
            ],
            'audio_quality_score' => [
                'type' => 'DECIMAL',
                'constraint' => '3,1',
                'null' => true,
            ],
            'structure_quality_score' => [
                'type' => 'DECIMAL',
                'constraint' => '3,1',
                'null' => true,
            ],
            'accessibility_score' => [
                'type' => 'DECIMAL',
                'constraint' => '3,1',
                'null' => true,
            ],
            'overall_score' => [
                'type' => 'DECIMAL',
                'constraint' => '3,1',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'approved', 'rejected', 'needs_improvement'],
                'default' => 'pending',
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'recommendations' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'reviewed_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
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
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('reviewer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('course_quality_reviews');

        // Quality Metrics table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'metric_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
            ],
            'metric_value' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false,
            ],
            'metric_type' => [
                'type' => 'ENUM',
                'constraint' => ['percentage', 'count', 'score', 'duration'],
                'default' => 'percentage',
            ],
            'category' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false,
            ],
            'period' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => false,
            ],
            'recorded_at' => [
                'type' => 'TIMESTAMP',
                'null' => false,
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('quality_metrics');

        // Testing Reports table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'test_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
            ],
            'test_type' => [
                'type' => 'ENUM',
                'constraint' => ['functional', 'performance', 'usability', 'accessibility', 'security'],
                'default' => 'functional',
            ],
            'tester_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'test_environment' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'test_scenario' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'test_steps' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'expected_result' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'actual_result' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['passed', 'failed', 'blocked', 'skipped'],
                'default' => 'failed',
            ],
            'severity' => [
                'type' => 'ENUM',
                'constraint' => ['low', 'medium', 'high', 'critical'],
                'default' => 'medium',
            ],
            'bug_description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'screenshots' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'test_duration' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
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
        $this->forge->addForeignKey('tester_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('testing_reports');

        // User Experience Feedback table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'feedback_type' => [
                'type' => 'ENUM',
                'constraint' => ['bug_report', 'feature_request', 'usability_issue', 'performance_issue', 'general'],
                'default' => 'general',
            ],
            'page_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'user_agent' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'device_type' => [
                'type' => 'ENUM',
                'constraint' => ['desktop', 'tablet', 'mobile'],
                'default' => 'desktop',
            ],
            'browser' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'os' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'subject' => [
                'type' => 'VARCHAR',
                'constraint' => 200,
                'null' => false,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'severity' => [
                'type' => 'ENUM',
                'constraint' => ['low', 'medium', 'high', 'critical'],
                'default' => 'medium',
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['open', 'in_progress', 'resolved', 'closed'],
                'default' => 'open',
            ],
            'assigned_to' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'resolution_notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'resolved_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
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
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('assigned_to', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('user_experience_feedback');

        // Quality Standards table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'standard_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
            ],
            'category' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'criteria' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'minimum_score' => [
                'type' => 'DECIMAL',
                'constraint' => '3,1',
                'null' => true,
            ],
            'weight' => [
                'type' => 'DECIMAL',
                'constraint' => '3,1',
                'default' => 1.0,
            ],
            'is_active' => [
                'type' => 'BOOLEAN',
                'default' => true,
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
        $this->forge->createTable('quality_standards');
    }

    public function down()
    {
        $this->forge->dropTable('quality_standards');
        $this->forge->dropTable('user_experience_feedback');
        $this->forge->dropTable('testing_reports');
        $this->forge->dropTable('quality_metrics');
        $this->forge->dropTable('course_quality_reviews');
    }
}
