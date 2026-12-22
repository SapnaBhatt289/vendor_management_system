<?php

namespace Loom\VMS\Model\Adapter;

use Magento\Framework\HTTP\Client\Curl as CurlClient;

class Razorpay extends CurlClient
{
    protected const END_POINT = 'https://api.razorpay.com/v1/fund_accounts/validations';

    /**
     * Set Printful Bearer Token Or Store Id
     *
     * @throws LocalizedException
     */
    protected function setHeadres($apiKey, $secretKey)
    {       
        $this->addHeader("Content-Type", "application/json");   
        $this->setCredentials($apiKey, $secretKey);
    }

   /**
     * Validate UPI function
     *
     * @param string $postData
     * @param string $apiKey
     * @param string $secretKey
     * @return array|string
     */
    public function validateBankAccount($postData, $apiKey, $secretKey)
    {
        $endPoint = self::END_POINT;
        $this->setHeadres($apiKey, $secretKey);
        $this->post($endPoint, $postData);
        $response = $this->getBody();
        return $response;
    }

    /**
     * Revalidate the details unction
     *
     * @param string $favId
     * @param string $apiKey
     * @param string $secretKey
     * @return string
     */
    public function reValidate($favId, $apiKey, $secretKey)
    {
        $this->setHeadres($apiKey, $secretKey);
        $endPoint = self::END_POINT.'/'.$favId;
        $this->get($endPoint);
        $response = $this->getBody();
        return $response;
    }
}