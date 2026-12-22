<?php
namespace Loom\VMS\Controller\Adminhtml\Vendor;

use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Eav\Model\Config;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Helper\StoreConfig;
use Loom\VMS\Model\Repository\VendorRepository;

class validateBankDetails extends \Magento\Backend\App\Action
{
    protected $logger;
    protected $resultFactory;
    protected $eavConfig;
    protected $storeConfig;
    protected $vendorRepository;

    public function __construct(
        Context $context,       
        Logger $logger,
        ResultFactory $resultFactory,
        Config $eavConfig,
        StoreConfig $storeConfig,
        VendorRepository $vendorRepository = null
    ){      
        $this->logger = $logger;  
        $this->resultFactory = $resultFactory;
        $this->eavConfig = $eavConfig;
        $this->storeConfig = $storeConfig;
        $this->vendorRepository = $vendorRepository ?? ObjectManager::getInstance()->get(VendorRepository::class);
        return parent::__construct($context);
    }

    public function execute()
    { 
        try {
            $params = $this->getRequest()->getParams(); 
            $postData = $params['data'];
            $validate = $this->storeConfig->validateBankDetails($postData);
            if($validate['success'] == true){
                $update = [
                    'account_name' => $postData['account_name'],
                    'account_number' => $postData['account_number'],
                    'ifsc' => $postData['ifsc'],
                    'fund_acc_id' => $validate['fund_acc_id']
                ];
                $id = $postData['id'];
                $vendor = $this->vendorRepository->getById($id);
                $vendor->addData($update)->save();
                $result = [
                    'success' => true,
                    'msg' => $validate['message']
                ];
            } else {
                $result = [
                    'error' => true,
                    'msg' => $validate['message']
                ];
            }
        } catch(\Exception $e){
            $this->logger->info('ValidateVendor => '. $e->getMessage());
            $result = [
                'error' => true,
                'msg' => $e->getMessage()
            ];
        }
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($result);

        return $resultJson;
    }
}