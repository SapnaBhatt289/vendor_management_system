<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Catalog\Model\ProductFactory;
use Magento\Framework\Controller\ResultFactory;

class ValidateSku extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Magento\Catalog\Model\ProductFactory
     */
    protected $productFactory;


    public function __construct(
        Context $context,
        ProductFactory $productFactory
    ) {
        $this->productFactory = $productFactory;
        parent::__construct($context);
    }
    
    public function execute()
    {
        try {
            $return = [
                'error' => true,
                'msg' => 'sku not found'
            ];
            $params = $this->getRequest()->getParams(); 
            $sku = $params['sku'];
            $product = $this->productFactory->create();
            $id = $product->getIdBySku($sku);
            $itemOptions = [];
            $itemOptions[] = 'Select Size';
            if($id){
                $_product = $product->load($id);
                $productAttributeOptions = $_product->getTypeInstance()->getConfigurableOptions($_product);
                foreach($productAttributeOptions as $attr){
                    foreach($attr as $p){
                        $itemOptions[] = $p['default_title'];      
                    }
                }
                $return = [
                    'success' => true,
                    'msg' => 'sku is available',
                    'size' => $itemOptions
                ];
            }
        } catch(\Exception $e){
            $return = [
                'error' => true,
                'msg' => $e->getMessage()
            ];
        }
        return $this->resultFactory->create(ResultFactory::TYPE_JSON)->setData($return);
    }
}