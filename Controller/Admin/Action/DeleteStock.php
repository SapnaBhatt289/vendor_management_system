<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\StockSheetRepository;

class DeleteStock extends \Magento\Framework\App\Action\Action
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
            $result = [];               
            $params = $this->getRequest()->getParams(); 
            $id = $params['item_id'];
    
            $msg = 'Item(s) are deleted successfully.';
            
            foreach($id as $_id){
                $this->stockSheetRepo->deleteById($_id);
            }
            
            $result =  [
                'success' => true,
                'msg' => $msg
            ];
        } catch (\Exception $e) {
            $this->logger->info('DeleteStock => '. $e->getMessage());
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
