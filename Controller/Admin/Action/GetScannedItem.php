<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\StockSheetRepository;

class GetScannedItem extends \Magento\Framework\App\Action\Action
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
     * Construct function
     *
     * @param Context $context
     * @param Logger $logger
     * @param StockSheetRepository $stockSheetRepo
     */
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
            $param = [];               
            $params = $this->getRequest()->getParams(); 
            $vendorId = $params['vendor_id'];  
            $param['not_shipped'] = true;
            $param['scanned_item'] = true;
            $stockId = [];
            $stockColl = $this->stockSheetRepo->getStockItemCollection($vendorId, $param);
            foreach($stockColl as $stock){
                $isScanned = $stock->getScannedAt();
                if($isScanned)   {
                    $stockId[] = $stock->getId();
                }
            }
            $result =  [
                'success' => true,
                'id' => $stockId
            ];
        } catch (\Exception $e) {
            $this->logger->info('GetScannedItem => '. $e->getMessage());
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
