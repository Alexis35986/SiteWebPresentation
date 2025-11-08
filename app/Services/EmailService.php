<?php

namespace App\Services;

use SendinBlue\Client\Api\TransactionalEmailsApi;
use SendinBlue\Client\Configuration;
use SendinBlue\Client\Model\SendSmtpEmail;

class EmailService
{
    protected $apiInstance;

    public function __construct()
    {
        $config = Configuration::getDefaultConfiguration()->setApiKey('api-key', env('BREVO_API_KEY'));
        $this->apiInstance = new TransactionalEmailsApi(
            new \GuzzleHttp\Client(),
            $config
        );
    }

    public function send(string $to, string $subject, string $content)
    {
        $email = new SendSmtpEmail([
            'to' => [[ 'email' => $to ]],
            'sender' => [
                'name' => env('MAIL_FROM_NAME'),
                'email' => env('MAIL_FROM_ADDRESS')
            ],
            'subject' => $subject,
            'htmlContent' => "<html><body>$content</body></html>"
        ]);

        return $this->apiInstance->sendTransacEmail($email);
    }
}
