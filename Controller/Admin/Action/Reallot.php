<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\StockSheetRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;
use Loom\VMS\Helper\StoreConfig;

class Reallot extends \Magento\Framework\App\Action\Action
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
     * @var StoreConfig
     */
    protected $helper;

    public function __construct(
        Context $context,
        Logger $logger,
        StockSheetRepository $stockSheetRepo,
        SalesOrderItemRepository $salesItemRepo,
        StoreConfig $helper
    ) {
        $this->logger = $logger;
        $this->stockSheetRepo = $stockSheetRepo;
        $this->salesItemRepo = $salesItemRepo;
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
            $result = [];               
            $params = $this->getRequest()->getParams(); 
            $vendorId = $params['vendor_id'];
            $itemArr = $params['item_id'];
            
            $parentItemId = $itemArr['parent_item_id'];
            $parentSku = $itemArr['parent_sku'];
            $parentSize = $itemArr['parent_size'];
            $reallotedItemId = $itemArr['realloted_item_id'];
            $parentRowId = $itemArr['entity_id'];
            $remarks = $itemArr['remarks'];

            $reallotItem = $this->salesItemRepo->getByItemId($reallotedItemId);
            $stock = $this->stockSheetRepo->getById($parentRowId);        

            $actionHistory = [
                'action' => 'Reallot',
                'action_time' => date('Y-m-d H:i:s')
            ];

            $history = $stock->getClickHistory() ? unserialize($stock->getClickHistory()) : [];
            if (!is_array($history)) {
                $history = [];
            } elseif (isset($history['action'])) {
                // Case where a single history entry was saved directly as an assoc array
                $history = [$history];
            } 
            $history[] = $actionHistory;

            if(isset($params['force_reallot'])){               
                $stock->setIsReallotted(1);
                $stock->setRemarks($remarks);
                $stock->setClickHistory(serialize($history));
                $stock->setReallotatedItemId($reallotedItemId);
                $stock->setReallotmentTime(date('Y-m-d H:i:s'));
                $stock->save();            
                
                // update allot_status 5 in loom_sales_order_item
                $this->updateAllotStatus($reallotItem);

                $result =  [
                    'success' => true,
                    'msg' => 'Item is realloted successfully.'
                ];
            } else {
                // check if reallotedItemId already realloted
                $reallotParentItemId = '';
                $reallotStock = $this->stockSheetRepo->collectionFactory->create()->addFieldToFilter('reallotated_item_id', $reallotedItemId)->getFirstItem();
                if($reallotStock->getId()){
                    $reallotParentItemId = $reallotStock->getItemId();
                }
                if(!$reallotParentItemId){
                    // check sku and size are same                
                    $_reallotItem = $reallotItem->getFirstItem();
                    $reallotedSku = $_reallotItem->getParentSku();
                    $itemOption = $_reallotItem->getProductOptions();
                    $options = $this->helper->getProductOption($itemOption);
                    $reallotedSize = '';
                    if($options['new_size'] != ''){
                        $reallotedSize = $options['new_size'];
                    } else {
                        $reallotedSize = $options['old_size'];
                    }

                    if(($parentSku == $reallotedSku) && ($parentSize == $reallotedSize)){                
                        $stock->setIsReallotted(1);
                        $stock->setRemarks($remarks);
                        $stock->setClickHistory(serialize($history));
                        $stock->setReallotatedItemId($reallotedItemId);
                        $stock->setReallotmentTime(date('Y-m-d H:i:s'));
                        $stock->save();            
                        
                        // update allot_status 5 in loom_sales_order_item
                        $this->updateAllotStatus($reallotItem);

                        $result =  [
                            'success' => true,
                            'msg' => 'Item is realloted successfully.'
                        ];
                    } else {
                        $message = __('Parent (%1) and allocated (%2) Item ID (SKU and size) mismatch detected. Are you sure you want to reallot?', $parentItemId, $reallotedItemId);
                        $result =  [
                            'warning' => true,
                            'msg' => $message
                        ];
                    } 
                } else {
                    $message = __('ItemId (%1) already realloted by ItemId (%2)', $reallotedItemId, $reallotParentItemId);
                    $result =  [
                        'error' => true,
                        'msg' => $message
                    ];
                }                  
            }   
                      
        } catch (\Exception $e) {
            $this->logger->info('Reallot item => '. $e->getMessage());
            $result =  [
                'error' => true,
                'msg' => $e->getMessage()
            ];
        }
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($result);
        return $resultJson;
    }

    /**
     * Update allot_status function
     *
     * @param SalesOrderItemRepository $item
     * @return void
     */
    protected function updateAllotStatus($item)
    {
        foreach($item as $_item){

            // check item is ontime or delayed
            $dueDate = $_item->getDispatchedDate();
            $todayDate = date('Y-m-d');
            $dueDateTime = new \DateTime($dueDate);
            $todayDateTime = new \DateTime($todayDate);
            $interval = $todayDateTime->diff($dueDateTime)->days * ($todayDateTime <= $dueDateTime ? 1 : -1);
            $status = ($interval >= 0) ? '1' : '0';

            $_item->setAllotStatus(5);
            $_item->setOntimeStatus($status);
            $_item->save();
        }
    }
}
