<?php

namespace Loom\VMS\Controller\Account;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;
use Magento\Framework\Encryption\EncryptorInterface;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\ResourceModel\VendorLogin\CollectionFactory as UserNumberCollFactory;
use Loom\VMS\Model\Session;

class ValidateOtp extends \Magento\Framework\App\Action\Action
{
    public const COOKIE_NAME = "loom_vendor";

    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var UserNumberCollFactory
     */
    protected $numberCollFactory;

    /**
     * @var Session
     */
    protected $userSession;

    /**
     * @var \Magento\Framework\Stdlib\CookieManagerInterface
     */
    protected $_cookieManager;

    /**
     * @var \Magento\Framework\Stdlib\Cookie\CookieMetadataFactory
     */
    protected $_cookieMetadataFactory;

    protected $encryptor;

    public function __construct(
        Context $context,
        Logger $logger,
        UserNumberCollFactory $numberCollFactory,
        Session $userSession,
        CookieManagerInterface $cookieManager,
        CookieMetadataFactory $cookieMetadataFactory,
        EncryptorInterface $encryptor
    ) {
        $this->logger = $logger;
        $this->numberCollFactory = $numberCollFactory;
        $this->userSession = $userSession;
        $this->_cookieManager = $cookieManager;
        $this->_cookieMetadataFactory = $cookieMetadataFactory;
        $this->encryptor = $encryptor;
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
            $result = [
                'error' => true,
                'msg' => 'invalid OTP.'
            ];
            $params = $this->getRequest()->getParams(); 
            $data = $params['data'];
            $mobileNumber = $data['phone_number'];
            $vendorId = $data['vendor_id'] ?? '';
            $userOtp = $data['otp'];
            $error = false;

            $numberColl  = $this->numberCollFactory->create()->addFieldToFilter('phone_number', $mobileNumber);
            if($vendorId){
                $numberColl = $numberColl->addFieldToFilter('parent_id', $vendorId);
            }
            if($numberColl->getSize() > 0){
                foreach($numberColl as $coll){
                    $userId = $coll->getId();
                    $savedOtp = $coll->getOtp();
                    $salt = $coll->getSalt();
                    $failureNum = $coll->getFailureNum();
                    $expiresAt = $coll->getOtpExpiresAt();
                    $updatedAt = $coll->getUpdatedAt();
                    $vendorId = $coll->getParentId();
                    $canEdit = $coll->getCanEdit();
                }

                $expiresDatetime = new \DateTime($expiresAt);
                $currDatetime = new \DateTime();
                $interval = $expiresDatetime->diff($currDatetime);
                $minutesLeft = $interval->format('%i');
                if ($savedOtp == null || $minutesLeft <= 0) {
                    $error = true;
                    $result = [
                        'error' => true,
                        'msg' => 'No matching record found.'
                    ];
                } 
                if(!$error){
                    // $updatedAtTime = new \DateTime(date("Y-m-d H:i:s", strtotime($updatedAt)));
                    // $currentTime = new \DateTime();
                    // $diffInSeconds = $currentTime->getTimestamp() - $updatedAtTime->getTimestamp();
                    // $minutes = floor($diffInSeconds / 60);

                    // if ($minutes > 10) {
                    //     $result = [
                    //         'error' => true,
                    //         'msg' => 'This OTP has expired!'
                    //     ];
                    // } else {
                        $isValidOtp = $this->verifyOtp($userOtp, $savedOtp, $salt);
                        if($isValidOtp && $failureNum < 4){
                            // login customer
                            $this->logoutAdmin();
                            $this->userSession->setUserId($userId);
                            $this->userSession->setUserPermission($canEdit);
                            $this->setCookie($vendorId);                            
                            $result = [
                                'success' => true,
                                'msg' => 'valid OTP.'
                            ];
                        } else {
                            foreach($numberColl as $coll){
                                $coll->setFailureNum($failureNum + 1);
                                $coll->save();
                            }                       
                        }
                    // }
                }
            }        
        } catch (\Exception $e) {
            $this->logger->info('validate otp => '. $e->getMessage());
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
     * Verify OTP function
     *
     * @param int $userOTP
     * @param string $savedOTP
     * @param string $salt
     * @return string
     */
    private function verifyOtp($userOTP, $savedOTP, $salt)
    {
        $hashedEnteredOTP = hash('sha256', $userOTP . $salt);
        return hash_equals($savedOTP, $hashedEnteredOTP);
    }

    /**
     * Set vendor id in cookies function
     *
     * @param int $value
     * @param integer $duration
     * @return void
     */
    public function setCookie($vendorId, $duration = 86400)
    {
        $encryptedId = $this->encryptor->encrypt($vendorId);
        $metadata = $this->_cookieMetadataFactory->createPublicCookieMetadata();
        $metadata->setDuration($duration);
        $metadata->setPath('/');
        $metadata->setHttpOnly(false);

        $this->_cookieManager->setPublicCookie(self::COOKIE_NAME, $encryptedId, $metadata);
    }

    /**
     * Logout Admin user function
     *
     * @return void
     */
    protected function logoutAdmin()
    {
        $this->userSession->logoutAdmin(true);
        if ($this->_cookieManager->getCookie('loom_manager')) {
            $metadata = $this->_cookieMetadataFactory->createCookieMetadata();
            $metadata->setPath('/');
            $this->_cookieManager->deleteCookie('loom_manager', $metadata);
        }
    }

}
