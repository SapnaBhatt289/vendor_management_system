<?php

namespace Loom\VMS\Controller\Account;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\ResourceModel\VendorLogin\CollectionFactory as UserNumberCollFactory;
use Loom\VMS\Model\Repository\VendorRepository;

class ValidateNumber extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var UserNumberCollFactory
     */
    protected $numberCollFactory;

    /**
     * @var VendorRepository
     */
    protected $vendorRepo;

    public function __construct(
        Context $context,
        Logger $logger,
        UserNumberCollFactory $numberCollFactory,
        VendorRepository $vendorRepo = null
    ) {
        $this->logger = $logger;
        $this->numberCollFactory = $numberCollFactory;
        $this->vendorRepo = $vendorRepo ?? ObjectManager::getInstance()->get(VendorRepository::class);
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
            $number = $data['phone_number'];
            $numberColl  = $this->numberCollFactory->create()->addFieldToFilter('phone_number', $number)->getData();
            $dataCount = count($numberColl);
            if($dataCount == 0){
                $result = [
                    'error' => true,
                    'msg' => 'Number is not registered.'
                ];
            } else if($dataCount == 1){
                $result = [
                    'success' => true,
                    'msg' => 'valid number'
                ];
            } else if($dataCount > 1){
                foreach($numberColl as $coll){
                    $vendorId = $coll['parent_id'];
                    $vendorColl = $this->vendorRepo->getById($vendorId);
                    $vendorName = $vendorColl->getVendorName();
                    $result[] = [
                        'id' => $coll['id'],
                        'vendor_id' => $coll['parent_id'],
                        'vendor_name' => $vendorName
                    ];
                }
            }          
        } catch (\Exception $e) {
            $this->logger->info('validate number2 => '. $e->getMessage());
            $result =  [
                'error' => true,
                'msg' => $e->getMessage()
            ];
        }
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($result);
        return $resultJson;
    }
}
