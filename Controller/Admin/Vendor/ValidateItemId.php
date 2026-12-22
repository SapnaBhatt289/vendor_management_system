<?php

namespace Loom\VMS\Controller\Admin\Vendor;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;
use Loom\VMS\Model\Repository\SalesOrderRepository;
use Loom\VMS\Logger\Logger;

class ValidateItemId extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var SalesOrderItemRepository
     */
    protected $itemRepo;

    /**
     * @var SalesOrderRepository
     */
    protected $orderRepo;

    public function __construct(
        Context $context,
        Logger $logger,
        SalesOrderItemRepository $itemRepo,
        SalesOrderRepository $orderRepo
    ) {
        $this->logger = $logger;
        $this->itemRepo = $itemRepo;
        $this->orderRepo = $orderRepo;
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
            $itemId = $params['item_id'];
            $result =  [
                'error' => true,
            ];
           
            $item = $this->itemRepo->getByItemId($itemId)->getFirstItem();
            if($item->getId()){
                $parentId = $item->getParentId();
                $order = $this->orderRepo->getById($parentId);
                $result =  [
                    'success' => true,
                    'order_id' => $order->getOrderId()
                ]; 
            }                                
        } catch (\Exception $e) {
            $this->logger->info('ValidateItemId => '. $e->getMessage());
            $result =  [
                'error' => true,
            ];
        }
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($result);
        return $resultJson;
    }
}
