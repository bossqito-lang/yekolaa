<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMaxiCashLogs extends Migration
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
            'transaction_id' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'comment' => 'MaxiCash Transaction ID'
            ],
            'reference' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
                'comment' => 'Our internal reference'
            ],
            'payment_type' => [
                'type' => 'ENUM',
                'constraint' => ['PayNowSync', 'PayCreditCard', 'TopUpMobileMoney'],
                'null' => false,
                'comment' => 'MaxiCash payment method'
            ],
            'pay_type' => [
                'type' => 'INT',
                'constraint' => 3,
                'null' => true,
                'comment' => '1=Airtel, 2=M-Pesa, 3=Orange, 51=RAKKACash, 52=AfriMoney'
            ],
            'amount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false,
                'comment' => 'Amount in cents'
            ],
            'currency' => [
                'type' => 'ENUM',
                'constraint' => ['USD', 'ZAR', 'CDF', 'maxiDollar', 'maxiRand'],
                'null' => false,
                'default' => 'USD'
            ],
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
                'comment' => 'Customer phone number'
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => 'Customer email'
            ],
            'request_data' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'JSON request data sent to MaxiCash'
            ],
            'response_data' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'JSON response data from MaxiCash'
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'success', 'failed', 'cancelled'],
                'null' => false,
                'default' => 'pending'
            ],
            'error_message' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'Error message if payment failed'
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'comment' => 'User who made the payment'
            ],
            'course_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'comment' => 'Course being purchased'
            ],
            'enrollment_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'comment' => 'Enrollment created after successful payment'
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
                'default' => 'CURRENT_TIMESTAMP'
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => false,
                'default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('transaction_id');
        $this->forge->addKey('reference');
        $this->forge->addKey('status');
        $this->forge->addKey('created_at');
        $this->forge->addKey(['user_id', 'course_id']);
        
        $this->forge->createTable('maxicash_logs');
    }

    public function down()
    {
        $this->forge->dropTable('maxicash_logs');
    }
} 