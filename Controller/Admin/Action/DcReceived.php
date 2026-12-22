<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\DeliveryChallanRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;

class DcReceived extends \Magento\Framework\App\Action\Action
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
    protected $salesItemRepo;

    /**
     * Construct function
     *
     * @param Context $context
     * @param Logger $logger
     * @param DeliveryChallanRepository $dcRepo
     * @param SalesOrderItemRepository $salesItemRepo
     */
    public function __construct(
        Context $context,
        Logger $logger,
        DeliveryChallanRepository $dcRepo,
        SalesOrderItemRepository $salesItemRepo
    ) {
        $this->logger = $logger;
        $this->dcRepo = $dcRepo;
        $this->salesItemRepo = $salesItemRepo;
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
            $dcId = $params['dc_id'];
            $id = implode(',', $dcId);
            $idArr = explode(',', $id);
            $dcColl = $this->dcRepo->getList($idArr);
            $itemIdArr = [];
            foreach($dcColl as $challan){
                $itemIdArr[] = $challan['item_id'];
            }
            // mark received in dc table
            $update = [
                'is_received' => 1,
                'received_date' => date('Y-m-d H:i:s')
            ];
            $this->dcRepo->markReceived($id, $update);
            $itemIds = implode(',', $itemIdArr);
            // update allot status 2 as dc received in loom_sales_order_item
            $itemColl = $this->salesItemRepo->getByItemId($itemIds);
            foreach($itemColl as $item){
                 // check item is ontime or delayed            

                if($item->getAllotStatus() != 3) {
                    
                    $dueDate = $item->getDispatchedDate();
                    $todayDate = date('Y-m-d');
                    $dueDateTime = new \DateTime($dueDate);
                    $todayDateTime = new \DateTime($todayDate);
                    $interval = $todayDateTime->diff($dueDateTime)->days * ($todayDateTime <= $dueDateTime ? 1 : -1);
                    $status = ($interval >= 0) ? '1' : '0';

                    $item->setOntimeStatus($status);
                    $item->setAllotStatus(2); 
                    $item->save();
                }
               
            }
            $result =  [
                'success' => true,
                'msg' => 'Item(s) are marked received successfully.'
            ];

        } catch (\Exception $e) {
            $this->logger->info('DcReceived item => '. $e->getMessage());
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
