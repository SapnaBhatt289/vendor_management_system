<?php

namespace Loom\VMS\Controller\Admin\Vendor;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\StockSheetRepository;

class MarkUnallotable extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var StockSheetRepository
     */
    protected $stockSheetRepo;

    public function __construct(
        Context $context,
        Logger $logger,
        StockSheetRepository $stockSheetRepo
    ) {
        $this->logger = $logger;
        $this->stockSheetRepo = $stockSheetRepo;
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
            $entityIdArr = $params['item_id'];
            $action = $params['action'];
            $allotable = 0;
            $msg = 'Item(s) marked as Unallotable successfully.';
            if($action == 'mark-allotable'){
                $allotable = 1;
                $msg = 'Item(s) marked as allotable successfully.';
            }
            $ids = implode(',', $entityIdArr);
            $postData['id_arr'] = $ids;
            $stockColl = $this->stockSheetRepo->getStockItemCollection($vendorId, $postData);
            foreach($stockColl as $stock){
                $stock->setAllotable($allotable);
                $stock->save();            
            }
            $result =  [
                'success' => true,
                'msg' => $msg
            ];
        } catch (\Exception $e) {
            $this->logger->info('MarkUnallotable => '. $e->getMessage());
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
