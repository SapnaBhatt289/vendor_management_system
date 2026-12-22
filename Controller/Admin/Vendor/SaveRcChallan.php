<?php

namespace Loom\VMS\Controller\Admin\Vendor;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\SalesOrderItemRepository as LoomItemRepo;
use Loom\VMS\Model\Repository\ReturnChallanRepository;
use Loom\VMS\Model\Repository\ReturnChallanItemRepository;
use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Model\Repository\StockSheetRepository;
use Loom\VMS\Helper\StoreConfig;

class SaveRcChallan extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var LoomItemRepo
     */
    protected $itemRepo;

    /**
     * @var ReturnChallanRepository
     */
    protected $returnChallanRepo;

    /**
     * @var ReturnChallanItemRepository
     */
    protected $returnChallanItemRepo;

    /**
     * @var VendorRepository
     */
    protected $vendorRepo;

     /**
     * @var StockSheetRepository
     */
    protected $stockSheetRepo;

     /**
     * @var StoreConfig
     */
    protected $helper;

    public function __construct(
        Context $context,
        Logger $logger,
        LoomItemRepo $itemRepo,
        ReturnChallanRepository $returnChallanRepo,
        ReturnChallanItemRepository $returnChallanItemRepo,
        VendorRepository $vendorRepo,
        StockSheetRepository $stockSheetRepo,
        StoreConfig $helper
    ) {
        $this->logger = $logger;
        $this->itemRepo = $itemRepo;
        $this->returnChallanRepo = $returnChallanRepo;
        $this->returnChallanItemRepo = $returnChallanItemRepo;
        $this->vendorRepo = $vendorRepo;
        $this->stockSheetRepo = $stockSheetRepo;
        $this->helper = $helper;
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
            $parentArr = $itemsArr = [];
            $params = $this->getRequest()->getParams();
            $vendorId = $params['vendor_id'];
            $mappedId = $params['mapped_id'] ?? [];

            $rcDate = date("dmY", strtotime('+330 minutes'));
            $rcTime = date("His", strtotime('+330 minutes'));

            $vendorModel = $this->vendorRepo->getById($vendorId);
            $state = $vendorModel->getState();
            $vendorName = $vendorModel->getVendorName();
            $rcNumber = 'RC/'.$vendorName.'/'.$rcDate.'/'.$rcTime;

            $challanParam = [
                'post_param' => $params,
                'rc_number' => $rcNumber,
                'item_repo' => $this->itemRepo,
                'mapped_id' => $mappedId,
                'vendor_id' => $vendorId,
                'return_challan' => true
            ];
            if($state == 'DL'){
                [$parentArr, $itemsArr] = $this->helper->calculateSgstCgst($challanParam);
            } else if($state != 'DL') {
                [$parentArr, $itemsArr] = $this->helper->calculateIgst($challanParam);
            } else {
                $result =  [
                    'error' => true,
                    'msg' => 'Vendor State not found.'
                ];
            }
            if($parentArr) {
                $rcEmptyModel = $this->returnChallanRepo->getEmptyModel();
                $rcEmptyModel->setData($parentArr);
                $this->returnChallanRepo->save($rcEmptyModel);
                $parentId = $rcEmptyModel->getId();
    
                foreach($itemsArr as $item){
                    $item['rc_id'] = $parentId;
                    $rcItemEmptyModel = $this->returnChallanItemRepo->getEmptyModel();
                    $rcItemEmptyModel->setData($item);
                    $this->returnChallanItemRepo->save($rcItemEmptyModel);
                }
                $result =  [
                    'success' => true,
                    'rc_id' => $parentId,
                    'msg' => 'Retrun challan created successfully.'
                ];

                //  update sticksheet for item is_shipped true
                $entityIds = array_keys($mappedId);
                $entityId = implode(',', $entityIds);
                $stockColl = $this->stockSheetRepo->getStockItemCollection($vendorId, ['id_arr' => $entityId]);
                foreach($stockColl as $stock){
                    $stock->setIsShipped(1);
                    $stock->setShippedAt(date('Y-m-d'));
                    $stock->save();
                }
            }
        } catch (\Exception $e) {
            $this->logger->info('SaveRcChallan => '. $e->getMessage());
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
