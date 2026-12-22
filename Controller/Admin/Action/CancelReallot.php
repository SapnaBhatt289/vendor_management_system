<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\StockSheetRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;

class CancelReallot extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var StockSheetRepository
     */
    protected $stockSheetRepo;

    /**
     * @var SalesOrderItemRepository
     */
    protected $salesItemRepo;

    /**
     * Construct function
     *
     * @param Context $context
     * @param Logger $logger
     * @param StockSheetRepository $stockSheetRepo
     * @param SalesOrderItemRepository $salesItemRepo
     */
    public function __construct(
        Context $context,
        Logger $logger,
        StockSheetRepository $stockSheetRepo,
        SalesOrderItemRepository $salesItemRepo
    ) {
        $this->logger = $logger;
        $this->stockSheetRepo = $stockSheetRepo;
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
            $vendorId = $params['vendor_id'];
            $idArr = $params['item_id'];
    
            $msg = 'Item(s) reallotment cancelled successfully.';
            
            $ids = implode(',', $idArr);
            $postData['id_arr'] = $ids;
            $reallotedItemId = [];
            $stockColl = $this->stockSheetRepo->getStockItemCollection($vendorId, $postData);
            foreach($stockColl as $stock){
                $reallotedItemId[] = $stock->getReallotatedItemId();
                $stock->setIsReallotted(0);
                $stock->setReallotatedItemId(0);
                $stock->save();            
            }

            $itemIds = implode(',', $reallotedItemId);
            // update allot status 0 as reallotment cancelled in loom_sales_order_item
            $update['allot_status'] = 0;
            $this->salesItemRepo->updateAllotStatus($itemIds, $update);  

            $result =  [
                'success' => true,
                'msg' => $msg
            ];
        } catch (\Exception $e) {
            $this->logger->info('CancelReallot => '. $e->getMessage());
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
