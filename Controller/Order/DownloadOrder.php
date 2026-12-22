<?php

namespace Loom\VMS\Controller\Order;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\SalesOrderItemRepository as LoomItemRepo;

class DownloadOrder extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var LoomItemRepo
     */
    protected $itemRepo;

    public function __construct(
        Context $context,
        Logger $logger,
        LoomItemRepo $itemRepo
    ) {
        $this->logger = $logger;
        $this->itemRepo = $itemRepo;
        parent::__construct($context);
    }

    /**
     * Get order data by date filter
     *
     * @return json data
     */
    public function execute()
    {
        try {
            $params = $this->getRequest()->getParams();
            $vendorId = $params['vendor_id']; 
            $itemData = [];           
            $salesList = $this->itemRepo->getOrderItemCollection($vendorId, $params);
            foreach($salesList as $item){
                $productOption = $item->getProductOptions();
                $option = $this->getProductOption($productOption);
                // $itemStatus = $this->getItemStatus();
                $itemData[] = [
                    'item_id' => $item->getItemId(),
                    'last_name' => $item->getCustomerLastname(),
                    'order_date' => $item->getCreatedAt(),
                    'item' => $item->getItemName(),
                    'sku' => $item->getParentSku(),
                    'size' => $option,
                    'HSN' => $item->getHsnCode(),
                    'price_on_website' => $item->getDomesticPrice(),
                    'cost_to_loom' => $item->getCostToLoom(),
                    // 'item_status' => '',
                ];
            }
            $result = [
                'success' => true,
                'data' => $itemData
            ];
        } catch (\Exception $e){
            $this->logger->info('DownloadOrder =>'. $e->getMessage());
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
     * Get Product option function
     *
     * @param array $productOption
     * @return string
     */
    private function getProductOption($productOption)
    {
        $itemOptions = '';
        $itemOptionsArray =[];
        if ($this->isSerialized($productOption)) {
            $itemOptionsArray = unserialize($productOption);                        
        } else {
            $itemOptions = $productOption['product_options'];
        }

        if(isset($itemOptionsArray['info_buyRequest']['new_size'])){
            $itemOptions = "Size : " . $itemOptionsArray['info_buyRequest']['new_size'];
        } else{
            if (isset($itemOptionsArray['attributes_info'])) {
                foreach ($itemOptionsArray['attributes_info'] as $option) {
                    if ($itemOptions != '') {
                        $itemOptions .= ", " . $option['label'] . ": " . $option['value'];
                    } else {
                        $itemOptions = $option['label'] . ": " . $option['value'];
                    }
                }
            }
        }
        return $itemOptions;
    }

    /**
     * Check if serialize function
     *
     * @param array $str
     * @return boolean
     */
    private function isSerialized($str) {
        return ($str == serialize(false) || @unserialize($str) !== false);
    }
}