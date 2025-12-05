<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFileStorageMapping extends Migration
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
            'file_type' => [
                'type' => 'ENUM',
                'constraint' => ['video', 'material', 'avatar', 'thumbnail'],
                'null' => false,
            ],
            'file_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'original_filename' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'minio_key' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],
            'meha_key' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],
            'file_size' => [
                'type' => 'BIGINT',
                'constraint' => 20,
                'null' => true,
            ],
            'upload_status' => [
                'type' => 'ENUM',
                'constraint' => ['uploading', 'completed', 'failed'],
                'default' => 'uploading',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => false,
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('file_storage_mapping');
    }

    public function down()
    {
        $this->forge->dropTable('file_storage_mapping');
    }
} 