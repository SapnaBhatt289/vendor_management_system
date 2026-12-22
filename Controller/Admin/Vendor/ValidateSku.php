<?php

namespace Loom\VMS\Controller\Admin\Vendor;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Magento\Catalog\Model\ProductFactory;
use Loom\VMS\Logger\Logger;

class ValidateSku extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var ProductFactory
     */
    protected $ProductFactory;

    public function __construct(
        Context $context,
        Logger $logger,
        ProductFactory $ProductFactory
    ) {
        $this->logger = $logger;
        $this->ProductFactory = $ProductFactory;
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
            $result = [];               
            $params = $this->getRequest()->getParams(); 
            $postVendorName = $params['vendor'];
            $sku = $params['sku'];
            $result =  [
                'error' => true,
            ];
            $itemOptions = [];
            $product = $this->ProductFactory->create()->loadByAttribute('sku', $sku);
            if($product){
                if($product->getManufacturer()){ 
                    $vendorName = $product->getAttributeText('manufacturer');
                    if($postVendorName == $vendorName){
                        if($product->getTypeId() == 'configurable'){
                            $productAttributeOptions = $product->getTypeInstance()->getConfigurableOptions($product);
                            foreach($productAttributeOptions as $attr){
                                foreach($attr as $p){
                                    $itemOptions[] = $p['default_title'];      
                                }
                            }
                        }                       
                        $result =  [
                            'success' => true,
                            'product_name' => $product->getName(),
                            'size' => $itemOptions
                        ];
                    }
                } 
            }                      
        } catch (\Exception $e) {
            $this->logger->info('ValidateSku1 => '. $e->getMessage());
            $result =  [
                'error' => true,
            ];
        }
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($result);
        return $resultJson;
    }
}
