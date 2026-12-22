<?php
namespace Loom\VMS\Controller\Adminhtml\Vendor;

use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Eav\Model\Config;
use Loom\VMS\Logger\Logger;


class ValidateVendor extends \Magento\Backend\App\Action
{
    protected const ATTRIBUTE_CODE = 'manufacturer';
    protected $logger;
    protected $resultFactory;
    protected $eavConfig;

    public function __construct(
        Context $context,       
        Logger $logger,
        ResultFactory $resultFactory,
        Config $eavConfig
    ){      
        $this->logger = $logger;  
        $this->resultFactory = $resultFactory;
        $this->eavConfig = $eavConfig;
        return parent::__construct($context);
    }

    public function execute()
    { 
        try {
            $result = [
                'success' => true
            ]; 
            $params = $this->getRequest()->getParams();
            $newOptionLabel = $params['vendor_name'];
            $error = false;
            $attribute = $this->eavConfig->getAttribute(\Magento\Catalog\Model\Product::ENTITY, self::ATTRIBUTE_CODE);
            $existingOptions = $attribute->getSource()->getAllOptions();
            foreach ($existingOptions as $option) {
                if ($option['label'] == $newOptionLabel) {
                    $error = true;
                    break;
                }
            }
            if($error){
                $result = [
                    'error' => true,
                    'msg' => 'Vendor '.$newOptionLabel.' already exist.'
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