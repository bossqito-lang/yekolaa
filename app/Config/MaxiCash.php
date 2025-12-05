<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class MaxiCash extends BaseConfig
{
    // Environment (test or live)
    public $environment = 'test';
    
    // API Endpoints
    public $endpoints = [
        'test' => [
            'pay_now_sync' => 'https://webapi-test.maxicashapp.com/Integration/PayNowSync',
            'pay_credit_card' => 'https://webapi-test.maxicashapp.com/Integration/PayCreditCard',
            'top_up_mobile_money' => 'https://webapi-test.maxicashapp.com/Integration/TopUpMobileMoney',
            'check_payment_status' => 'https://webapi-test.maxicashapp.com/Integration/CheckPaymentStatusByReference',
            'login' => 'https://webapitest.maxicashme.com/Integration/Login'
        ],
        'live' => [
            'pay_now_sync' => 'https://webapi.maxicashapp.com/Integration/PayNowSync',
            'pay_credit_card' => 'https://webapi.maxicashapp.com/Integration/PayCreditCard',
            'top_up_mobile_money' => 'https://webapi.maxicashapp.com/Integration/TopUpMobileMoney',
            'check_payment_status' => 'https://webapi.maxicashapp.com/Integration/CheckPaymentStatusByReference',
            'login' => 'https://webapi.maxicashme.com/Integration/Login'
        ]
    ];
    
    // Merchant Credentials
    public $merchantId = '';
    public $merchantPassword = '';
    public $integratorUsername = '';
    public $integratorPassword = '';
    
    // Default Currency (unique to account)
    public $defaultCurrency = 'USD';
    
    // Supported Currencies
    public $supportedCurrencies = [
        'USD' => [
            'name' => 'US Dollar',
            'symbol' => '$',
            'pay_types' => [0, 1, 2, 3, 51, 52] // All payment types supported
        ],
        'ZAR' => [
            'name' => 'South African Rand',
            'symbol' => 'R',
            'pay_types' => [0, 1, 2, 3, 51, 52]
        ],
        'CDF' => [
            'name' => 'Congolese Franc',
            'symbol' => 'FC',
            'pay_types' => [0, 1, 2, 3, 51, 52]
        ],
        'maxiDollar' => [
            'name' => 'Maxi Dollar',
            'symbol' => '$',
            'pay_types' => [0, 1, 2, 3, 51, 52]
        ],
        'maxiRand' => [
            'name' => 'Maxi Rand',
            'symbol' => 'R',
            'pay_types' => [0, 1, 2, 3, 51, 52]
        ]
    ];
    
    // Payment Types
    public $paymentTypes = [
        0 => 'MaxiCash',
        1 => 'Airtel Money',
        2 => 'M-Pesa',
        3 => 'Orange Money',
        51 => 'RAKKACash',
        52 => 'AfriMoney'
    ];
    
    // Mobile Money Providers by Country
    public $mobileMoneyProviders = [
        'DRC' => [
            1 => 'Airtel Money',
            2 => 'M-Pesa',
            3 => 'Orange Money',
            51 => 'RAKKACash',
            52 => 'AfriMoney'
        ],
        'Kenya' => [
            2 => 'M-Pesa'
        ],
        'Tanzania' => [
            2 => 'M-Pesa'
        ],
        'Uganda' => [
            1 => 'Airtel Money',
            2 => 'M-Pesa'
        ]
    ];
    
    // Timeout settings
    public $timeout = 30; // seconds
    
    // Webhook URLs
    public $webhookUrls = [
        'success' => '',
        'cancel' => '',
        'decline' => '',
        'notify' => ''
    ];
    
    // Logging settings
    public $enableLogging = true;
    public $logLevel = 'info'; // debug, info, warning, error
    
    /**
     * Get API endpoint based on environment
     */
    public function getEndpoint($method)
    {
        return $this->endpoints[$this->environment][$method] ?? null;
    }
    
    /**
     * Get current environment
     */
    public function isTest()
    {
        return $this->environment === 'test';
    }
    
    /**
     * Get currency symbol
     */
    public function getCurrencySymbol($currency)
    {
        return $this->supportedCurrencies[$currency]['symbol'] ?? '$';
    }
    
    /**
     * Validate currency
     */
    public function isValidCurrency($currency)
    {
        return isset($this->supportedCurrencies[$currency]);
    }
    
    /**
     * Get supported payment types for currency
     */
    public function getSupportedPayTypes($currency)
    {
        return $this->supportedCurrencies[$currency]['pay_types'] ?? [];
    }
    
    /**
     * Convert amount to cents (MaxiCash requirement)
     */
    public function toCents($amount)
    {
        return (int)($amount * 100);
    }
    
    /**
     * Convert cents to amount
     */
    public function fromCents($cents)
    {
        return $cents / 100;
    }
} 