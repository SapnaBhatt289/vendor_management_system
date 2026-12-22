<?php

namespace Loom\VMS\Controller\Account;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\ResourceModel\VendorLogin\CollectionFactory as UserNumberCollFactory;

class SendOtp extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var UserNumberCollFactory
     */
    protected $numberCollFactory;

    public function __construct(
        Context $context,
        Logger $logger,
        UserNumberCollFactory $numberCollFactory
    ) {
        $this->logger = $logger;
        $this->numberCollFactory = $numberCollFactory;
        parent::__construct($context);
    }
    
    /**
     * Make Store and select Store
     *
     * @return json data
     */
    public function execute()
    {
        try {
            $params = $this->getRequest()->getParams(); 
            $data = $params['data'];
            $mobileNumber = $data['phone_number'];
            $vendorId = $data['vendor_id'];
            $otpDetails = $this->createOTP();
            if ($otpDetails['otp'] != null && $mobileNumber) {
                $numberColl = $this->numberCollFactory->create()->addFieldToFilter('phone_number', $mobileNumber);
                if($vendorId){
                    $numberColl = $numberColl->addFieldToFilter('parent_id', $vendorId);
                }
                foreach($numberColl as $coll){
                    $coll->setOtp($otpDetails['hashed_otp'])
                        ->setSalt($otpDetails['salt'])
                        ->setOtpExpiresAt($otpDetails['expires_at'])
                        ->save();
                }
                $this->sendOtpSMS($otpDetails['otp'], $mobileNumber);
                $result = [
                    'success' => true,
                    'otp_send' => 1
                ];
            }         
        } catch (\Exception $e) {
            $this->logger->info('validate number1 => '. $e->getMessage());
            $result =  [
                'error' => true,
                'msg' => $e->getMessage()
            ];
        }
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($result);
        return $resultJson;
    }

      /**
     * Create OTP function
     *
     * @return array
     */
    private function createOTP(): array
    {
        $otp = sprintf("%04d", mt_rand(1, 9999));
        $otpExpiresAt = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")." +10 minutes"));
        $salt = bin2hex(random_bytes(16));    
        $hashedOTP = $this->hashOTP($otp, $salt);
        
        return [
            'otp' => $otp,
            'hashed_otp' => $hashedOTP,
            'salt'  => $salt,
            'expires_at' => $otpExpiresAt
        ];
    }

    /**
     * Hash OTP function
     *
     * @param int $otp
     * @param string $salt
     * @return void
     */
    private function hashOTP($otp, $salt)
    {
        return hash('sha256', $otp . $salt);
    }

    /**
     * Send OTP function
     *
     * @param int $otp
     * @param int $mobileNumber
     * @return void
     */
    private function sendOtpSMS($otp, $mobileNumber): void
    {
        $message = urlencode($otp . " is OTP to login to your The Loom Customer Account.

        The Loom
        www.theloom.in
        7666-490-490");

        file_get_contents('https://smsc5.smsconnexion.com/sendsms/bulksms.php?username=THELOOM&password=loom21&type=TEXT&sender=LOOMCB&entityId=1001535550000010298&tempId=1007392651569525680&mobile=' . $mobileNumber . '&message=' . $message);
    }
}
