<?php
namespace Loom\VMS\Controller\Admin\Vendor;

use Magento\Framework\App\Action\Context;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\StockSheetRepository;

class SaveManualStock extends \Magento\Framework\App\Action\Action
{
    protected $categoryRepo;
    protected $logger;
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

    public function execute()
    {
        try{
            $resultRedirect = $this->resultRedirectFactory->create();
            $params = $this->getRequest()->getPostValue(); 
            if($params){
                $insertData = [
                    'order_id' => $params['order_id'],
                    'item_id' => $params['item_id'],
                    'vendor_id' => $params['vendor_id'],
                    'product_name' => $params['product_name'],
                    'sku' => $params['sku'],
                    'size' => $params['size'],
                    'allotable' => $params['allotable'],
                    'dc_number' => $params['dc_number'],
                    'remarks' => $params['remarks']
                ];
                $emptyModel = $this->stockSheetRepo->getEmptyModel();
                $emptyModel->setData($insertData)->save();
            }         

        }catch(\Exception $e){
            $this->logger->info('SaveAttribute => '. $e->getMessage());
        }      
        return $this->resultRedirectFactory->create()->setPath(
            'vms/admin_vendor/stockform'
        );
    }
}