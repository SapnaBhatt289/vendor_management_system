<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\StockSheetRepository;

class HideItem extends \Magento\Framework\App\Action\Action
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
            $postData = $this->getRequest()->getParams();           
            $vendorId = $postData['vendor_id'];
            $params = $postData['item_id'];
            $id = $params['entity_id'];
            $remarks = $params['remarks'];

            $msg = 'Item(s) marked as hide successfully.';
           
            $stock = $this->stockSheetRepo->getById($id);            
            $stock->setHide(1);
            $stock->setRemarks($remarks);
            $stock->save();            
           
            $result =  [
                'success' => true,
                'msg' => $msg
            ];
        } catch (\Exception $e) {
            $this->logger->info('HideItem => '. $e->getMessage());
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
