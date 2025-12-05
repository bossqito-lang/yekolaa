<?php

namespace App\Services;

use Config\MaxiCash as MaxiCashConfig;
use CodeIgniter\HTTP\CURLRequest;

class MaxiCashService
{
    protected $config;
    protected $curl;
    protected $db;

    public function __construct()
    {
        $this->config = new MaxiCashConfig();
        $this->curl = \Config\Services::curlrequest();
        $this->db = \Config\Database::connect();
    }

    /**
     * Process PayNowSync payment (Mobile Money)
     */
    public function payNowSync($data)
    {
        $logId = $this->logRequest('PayNowSync', $data);
        
        try {
            // Validate currency
            if (!$this->config->isValidCurrency($data['currency'])) {
                throw new \Exception('Invalid currency: ' . $data['currency']);
            }

            // Validate pay type for currency
            $supportedPayTypes = $this->config->getSupportedPayTypes($data['currency']);
            if (!in_array($data['pay_type'], $supportedPayTypes)) {
                throw new \Exception('Pay type ' . $data['pay_type'] . ' not supported for currency ' . $data['currency']);
            }

            // Prepare request data
            $requestData = [
                'RequestData' => [
                    'Amount' => (string)$this->config->toCents($data['amount']),
                    'Reference' => $data['reference'],
                    'Telephone' => $data['phone']
                ],
                'MerchantID' => $this->config->merchantId,
                'MerchantPassword' => $this->config->merchantPassword,
                'PayType' => $data['pay_type'],
                'CurrencyCode' => $data['currency']
            ];

            // Make API call
            $response = $this->makeApiCall('pay_now_sync', $requestData);
            
            // Log response
            $this->logResponse($logId, $response);
            
            // Update log status
            $this->updateLogStatus($logId, $response['ResponseStatus'] ?? 'failed', $response['ResponseError'] ?? null);
            
            return $response;
            
        } catch (\Exception $e) {
            $this->logError($logId, $e->getMessage());
            throw $e;
        }
    }

    /**
     * Process PayCreditCard payment
     */
    public function payCreditCard($data)
    {
        $logId = $this->logRequest('PayCreditCard', $data);
        
        try {
            // Validate currency
            if (!$this->config->isValidCurrency($data['currency'])) {
                throw new \Exception('Invalid currency: ' . $data['currency']);
            }

            // Prepare request data
            $requestData = [
                'PayType' => 'MaxiCash',
                'MerchantID' => $this->config->merchantId,
                'MerchantPassword' => $this->config->merchantPassword,
                'Amount' => (string)$this->config->toCents($data['amount']),
                'Currency' => $data['currency'],
                'Telephone' => $data['phone'],
                'Language' => $data['language'] ?? 'en',
                'Reference' => $data['reference'],
                'SuccessURL' => $data['success_url'],
                'FailureURL' => $data['failure_url'],
                'CancelURL' => $data['cancel_url'],
                'NotifyURL' => $data['notify_url'] ?? '',
                'FirstName' => $data['first_name'],
                'LastName' => $data['last_name'],
                'Email' => $data['email'],
                'cData' => [
                    'cDate' => $data['card_expiry'],
                    'cNumber' => $data['card_number'],
                    'vCVV' => $data['card_cvv']
                ]
            ];

            // Make API call
            $response = $this->makeApiCall('pay_credit_card', $requestData);
            
            // Log response
            $this->logResponse($logId, $response);
            
            // Update log status
            $this->updateLogStatus($logId, $response['ResponseStatus'] ?? 'failed', $response['ResponseError'] ?? null);
            
            return $response;
            
        } catch (\Exception $e) {
            $this->logError($logId, $e->getMessage());
            throw $e;
        }
    }

    /**
     * Process TopUpMobileMoney payout
     */
    public function topUpMobileMoney($data)
    {
        $logId = $this->logRequest('TopUpMobileMoney', $data);
        
        try {
            // Get token first
            $token = $this->getToken();
            
            // Prepare request data
            $requestData = [
                'RequestData' => [
                    'Amount' => (string)$this->config->toCents($data['amount']),
                    'Reference' => $data['reference'],
                    'Telephone' => $data['phone'],
                    'BeneficiaryFirstName' => $data['beneficiary_first_name'],
                    'BeneficiarySurname' => $data['beneficiary_surname'],
                    'SenderFirstName' => $data['sender_first_name'],
                    'SenderSurname' => $data['sender_surname'],
                    'SenderTelephone' => $data['sender_phone'],
                    'SourceOfFund' => $data['source_of_fund'] ?? 'business'
                ],
                'UserToken' => $token,
                'ToAcountType' => $data['account_type'] // 1=Airtel, 2=Mpesa, 3=Orange
            ];

            // Make API call
            $response = $this->makeApiCall('top_up_mobile_money', $requestData);
            
            // Log response
            $this->logResponse($logId, $response);
            
            // Update log status
            $this->updateLogStatus($logId, $response['ResponseStatus'] ?? 'failed', $response['ResponseError'] ?? null);
            
            return $response;
            
        } catch (\Exception $e) {
            $this->logError($logId, $e->getMessage());
            throw $e;
        }
    }

    /**
     * Check payment status by reference
     */
    public function checkPaymentStatus($reference, $transactionId = '')
    {
        try {
            $requestData = [
                'MerchantID' => $this->config->merchantId,
                'MerchantPassword' => $this->config->merchantPassword,
                'Reference' => $reference,
                'TransactionID' => $transactionId
            ];

            $response = $this->makeApiCall('check_payment_status', $requestData);
            
            return $response;
            
        } catch (\Exception $e) {
            log_message('error', 'MaxiCash check payment status error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get authentication token for payouts
     */
    private function getToken()
    {
        try {
            $url = $this->config->getEndpoint('login') . '?IntegratorUsername=' . $this->config->integratorUsername . '&IntegratorPassword=' . $this->config->integratorPassword;
            
            $response = $this->curl->get($url, [
                'timeout' => $this->config->timeout,
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            
            if ($result['ResponseStatus'] === 'Success') {
                return $result['ResponseData'];
            } else {
                throw new \Exception('Failed to get token: ' . ($result['ResponseError'] ?? 'Unknown error'));
            }
            
        } catch (\Exception $e) {
            log_message('error', 'MaxiCash get token error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Make API call to MaxiCash
     */
    private function makeApiCall($method, $data)
    {
        $url = $this->config->getEndpoint($method);
        
        if (!$url) {
            throw new \Exception('Invalid API method: ' . $method);
        }

        $response = $this->curl->post($url, [
            'timeout' => $this->config->timeout,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ],
            'json' => $data
        ]);

        $result = json_decode($response->getBody(), true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON response from MaxiCash');
        }

        return $result;
    }

    /**
     * Log request to database
     */
    private function logRequest($paymentType, $data)
    {
        $logData = [
            'reference' => $data['reference'],
            'payment_type' => $paymentType,
            'pay_type' => $data['pay_type'] ?? null,
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'request_data' => json_encode($data),
            'user_id' => $data['user_id'] ?? null,
            'course_id' => $data['course_id'] ?? null,
            'status' => 'pending'
        ];

        $this->db->table('maxicash_logs')->insert($logData);
        return $this->db->insertID();
    }

    /**
     * Log response to database
     */
    private function logResponse($logId, $response)
    {
        $this->db->table('maxicash_logs')
            ->where('id', $logId)
            ->update([
                'response_data' => json_encode($response),
                'transaction_id' => $response['TransactionID'] ?? null,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
    }

    /**
     * Update log status
     */
    private function updateLogStatus($logId, $status, $errorMessage = null)
    {
        $updateData = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($errorMessage) {
            $updateData['error_message'] = $errorMessage;
        }

        $this->db->table('maxicash_logs')
            ->where('id', $logId)
            ->update($updateData);
    }

    /**
     * Log error
     */
    private function logError($logId, $errorMessage)
    {
        $this->db->table('maxicash_logs')
            ->where('id', $logId)
            ->update([
                'status' => 'failed',
                'error_message' => $errorMessage,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
    }

    /**
     * Get payment logs
     */
    public function getLogs($filters = [])
    {
        $query = $this->db->table('maxicash_logs')
            ->select('maxicash_logs.*, users.name as user_name, courses.title as course_title')
            ->join('users', 'users.id = maxicash_logs.user_id', 'left')
            ->join('courses', 'courses.id = maxicash_logs.course_id', 'left')
            ->orderBy('maxicash_logs.created_at', 'DESC');

        // Apply filters
        if (!empty($filters['status'])) {
            $query->where('maxicash_logs.status', $filters['status']);
        }

        if (!empty($filters['payment_type'])) {
            $query->where('maxicash_logs.payment_type', $filters['payment_type']);
        }

        if (!empty($filters['currency'])) {
            $query->where('maxicash_logs.currency', $filters['currency']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('maxicash_logs.created_at >=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('maxicash_logs.created_at <=', $filters['date_to']);
        }

        if (!empty($filters['search'])) {
            $query->groupStart()
                ->like('maxicash_logs.reference', $filters['search'])
                ->orLike('maxicash_logs.transaction_id', $filters['search'])
                ->orLike('maxicash_logs.phone', $filters['search'])
                ->orLike('maxicash_logs.email', $filters['search'])
                ->orLike('users.name', $filters['search'])
                ->orLike('courses.title', $filters['search'])
                ->groupEnd();
        }

        return $query->get()->getResult();
    }

    /**
     * Get payment statistics
     */
    public function getStatistics($filters = [])
    {
        $query = $this->db->table('maxicash_logs');

        // Apply filters
        if (!empty($filters['date_from'])) {
            $query->where('created_at >=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('created_at <=', $filters['date_to']);
        }

        $stats = [
            'total_transactions' => $query->countAllResults(),
            'total_amount' => $query->selectSum('amount')->get()->getRow()->amount ?? 0,
            'successful_transactions' => $query->where('status', 'success')->countAllResults(),
            'failed_transactions' => $query->where('status', 'failed')->countAllResults(),
            'pending_transactions' => $query->where('status', 'pending')->countAllResults()
        ];

        // Currency breakdown
        $currencyStats = $this->db->table('maxicash_logs')
            ->select('currency, COUNT(*) as count, SUM(amount) as total_amount')
            ->groupBy('currency')
            ->get()
            ->getResult();

        $stats['currency_breakdown'] = $currencyStats;

        return $stats;
    }
} 