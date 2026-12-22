<?php

namespace Loom\VMS\Controller\Order;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\DeliveryChallanRepository;

class ChallanHistory extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var DeliveryChallanRepository
     */
    protected $dcRepo;

    public function __construct(
        Context $context,
        Logger $logger,
        DeliveryChallanRepository $dcRepo
    ) {
        $this->logger = $logger;
        $this->dcRepo = $dcRepo;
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
            $itemId = $params['item_id'];
            $itemColl = $this->dcRepo->getItemChallanHistory($itemId);
            $dcHistory = [];
            foreach($itemColl as $item){
               
                $dcHistory[] = [
                    'dc_number' => $item->getDcNumber(),
                    'created_at' => $item->getCreatedAt(),
                    'is_received' => $item->getReceivedDate(),
                    'awb' => $item->getAwb(),
                    'dispatched_date' => $item->getDispatcDate()
                ];
             }
            $result =  [
                'success' => true,
                'history' => $dcHistory
            ];         
        } catch (\Exception $e) {
            $this->logger->info('ChallanHistory => '. $e->getMessage());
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
