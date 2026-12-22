<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\DeliveryChallanRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;

class CancelDc extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var DeliveryChallanRepository
     */
    protected $dcRepo;

    /**
     * @var SalesOrderItemRepository
     */
    protected $loomItemRepo;

    public function __construct(
        Context $context,
        Logger $logger,
        DeliveryChallanRepository $dcRepo,
        SalesOrderItemRepository $loomItemRepo
    ) {
        $this->logger = $logger;
        $this->dcRepo = $dcRepo;
        $this->loomItemRepo = $loomItemRepo;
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
            $dcId = $params['dc_id'];
            $id = implode(',', $dcId);
            $update = [
                'is_received' => 3
            ];
            $this->dcRepo->markReceived($id, $update);
            
            // update four month allot_status
            $itemList = $this->dcRepo->getList($id);
            $itemIdArr = [];
            foreach($itemList as $item){
                $itemIdArr[] = $item['item_id'];
            }
            $itemIds = implode(',', $itemIdArr);
            $itemColl = $this->loomItemRepo->getByItemId($itemIds);
            foreach($itemColl as $item){
                if($item->getAllotStatus() != 3) {

                    $dueDate = $item->getDispatchedDate();
                    $todayDate = date('Y-m-d');
                    $dueDateTime = new \DateTime($dueDate);
                    $todayDateTime = new \DateTime($todayDate);
                    $interval = $todayDateTime->diff($dueDateTime)->days * ($todayDateTime <= $dueDateTime ? 1 : -1);
                    $status = ($interval >= 0) ? '1' : '0';

                    $item->setOntimeStatus($status);   
                    $item->setAllotStatus(0);
                    $item->setMoveToBag(0);
                    $item->save();
                }
            }

            $result =  [
                'success' => true,
                'msg' => 'Challan has been cancelled successfully.'
            ];         
        } catch (\Exception $e) {
            $this->logger->info('CancelDc => '. $e->getMessage());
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
