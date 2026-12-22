<?php
namespace Loom\VMS\Helper;

use \Magento\Framework\App\Helper\Context;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\StockSheetRepository;
use Loom\VMS\Model\Repository\VendorCartRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;
use Loom\VMS\Model\ResourceModel\ReallotmentPriority\CollectionFactory;
use Loom\VMS\Helper\StoreConfig;
use Loom\VMS\Helper\Email;

class ReallotItem extends \Magento\Framework\App\Helper\AbstractHelper
{
     /**
     * @var Logger
     */
    public $logger;
    /**
     * @var StockSheetRepository
     */
    protected $stockSheetRepo;
    /**
     * @var SalesOrderItemRepository
     */
    protected $loomOrderItemRepo;
    /**
     * @var CollectionFactory
     */
    protected $priorityCollFactory;
    /**
     * @var StoreConfig
     */
    protected $helper;
     /**
     * @var VendorCartRepository
     */
    protected $vendorCartRepo;
     /**
     * @var Email
     */
    protected $emailHelper;

    
    public function __construct(
        Context $context,
        Logger $logger,
        StockSheetRepository $stockSheetRepo,
        SalesOrderItemRepository $loomOrderItemRepo,
        CollectionFactory $priorityCollFactory,
        StoreConfig $helper,
        VendorCartRepository $vendorCartRepo,
        Email $emailHelper
    ){
        parent::__construct($context);
        $this->logger = $logger;
        $this->stockSheetRepo = $stockSheetRepo;
        $this->loomOrderItemRepo = $loomOrderItemRepo;
        $this->priorityCollFactory = $priorityCollFactory;
        $this->helper = $helper;
        $this->vendorCartRepo = $vendorCartRepo;
        $this->emailHelper = $emailHelper;
    }
    
    /**
     * Reallot item function
     *
     * @param int $vendorId
     * @return array
     */
    public function reallotItems($vendorId = null)
    {
        try{   
            $result = [
                'error' => true,
                'msg' => 'somthing went wrong, please check with admin.'
            ];

            // remove allot_status in four month from 5 to 0  & mail item id to aman sir
            $reallotedFreeItemId = [];
            $templateVariable = [];
            $freeItemColl = $this->loomOrderItemRepo->getList()->addFieldToFilter('allot_status', 5);
            if($vendorId){
                $freeItemColl->addFieldToFilter('vendor_id', $vendorId);
            }
            foreach($freeItemColl as $freeItem){
                $reallotedFreeItemId[] = $freeItem->getItemId();
                $productOptions = $freeItem->getProductOptions();
                $options = $this->helper->getProductOption($productOptions);
                $reallotedSize = '';
                if($options['new_size'] != ''){
                    $reallotedSize = $options['new_size'];
                } else {
                    $reallotedSize = $options['old_size'];
                }
                $templateVariable[] = [
                    'item_id' => $freeItem->getItemId(),
                    'item_name' => $freeItem->getItemName(),
                    'sku' => $freeItem->getSku(),
                    'size' => $reallotedSize
                ];
                $freeItem->setAllotStatus(0);
                $freeItem->save();
            }

            if($reallotedFreeItemId){
                // send email
                $emailVars = [
                    'items' => $templateVariable
                ];
                $this->emailHelper->sendReallotItemMail($emailVars);

                // remove realloted itemid from stock sheet
                $itemIds = implode(',', $reallotedFreeItemId);
                $param['realloted_itemId'] = $itemIds;
                $reallotedStockItem  = $this->stockSheetRepo->getStockItemCollection(0, $param);
                foreach($reallotedStockItem as $_stockItem){
                    $_stockItem->setIsReallotted(0);
                    $_stockItem->setReallotatedItemId(0);
                    $_stockItem->save();
                }
            }

            $stockItem = $this->stockSheetRepo->getReallotItemData($vendorId);
            $priorityRow = $this->priorityCollFactory->create()
                        ->addFieldToFilter('schedule_date', ['lteq' => date('Y-m-d')])
                        ->addFieldToFilter('expiry_date', ['gteq' => date('Y-m-d')])
                        ->getFirstItem();

            $keys = [
                1 => 'one',
                2 => 'two',
                3 => 'three',
                4 => 'four',
                5 => 'five',
                6 => 'six',
                7 => 'seven',
                8 => 'eight',
                9 => 'nine',
                10 => 'ten',
            ];
            
            $priorityOrder = [];
            
            foreach ($keys as $index => $word) {
                $column = 'priority_' . $word;
                $priority = $priorityRow->getData($column);
                $code = strtoupper(trim($priority ? $priority : ''));
                if (!empty($code)) {
                    $priorityOrder[$code] = $index;
                }
            }

            $final = [];   
          
            $assignedFreeItems = []; // Track already used free items

            foreach ($stockItem as $row) {
                $freeItemId = $row['free_item'];

                // Skip if this free_item is already used
                if (in_array($freeItemId, $assignedFreeItems)) {
                    continue;
                }

                $allotmentStatus = $row['reallotment_status'];
                $allotable = array_flip(explode(',', $allotmentStatus ? $allotmentStatus : ''));
                if (isset($allotable['exclude'])) {
                    continue;
                }

                $today = strtolower(date("l"));
                if (isset($allotable[$today])) {
                    $stockItemSize = $row['stock_item_size'];
                    $_freeItemSize = '';
                    if ($stockItemSize) {
                        $freeItemSize = $this->helper->getProductOption($row['product_options']);
                        $_freeItemSize = $freeItemSize['new_size'] ?: $freeItemSize['old_size'];
                        if ($stockItemSize != trim($_freeItemSize)) {
                            continue;
                        }
                    }

                    $stockId = $row['stock_item'];
                    $stateName = $row['shipping_state'];
                    $stateCode = $this->helper->getStateCode($stateName) ?? 'intl';
                    $priority = isset($priorityOrder[$stateCode]) ? $priorityOrder[$stateCode] : 999;

                    $row['priority'] = $priority;

                    // Conflict resolution per stock_id
                    if (!isset($final[$stockId])) {
                        $final[$stockId] = $row;
                        $assignedFreeItems[] = $freeItemId; // Mark this free item as used
                    } else {
                        $existing = $final[$stockId];

                        $shouldReplace = false;
                        if ($row['is_urgent'] > $existing['is_urgent']) {
                            $shouldReplace = true;
                        } elseif ($row['is_urgent'] == $existing['is_urgent']) {
                            if ($row['is_urgent'] == 1 && $row['urgent_created_at'] < $existing['urgent_created_at']) {
                                $shouldReplace = true;
                            } elseif ($row['priority'] < $existing['priority']) {
                                $shouldReplace = true;
                            }
                        }

                        if ($shouldReplace) {
                            // Free previous free_item
                            $prevFreeItem = $existing['free_item'];
                            $key = array_search($prevFreeItem, $assignedFreeItems);
                            if ($key !== false) {
                                unset($assignedFreeItems[$key]);
                            }

                            // Assign new one
                            $final[$stockId] = $row;
                            $assignedFreeItems[] = $freeItemId;
                        }
                    }
                } else {
                    $result = [
                        'error' => true,
                        'msg' => 'Vendor is only allowed for reallotment on ' . $allotmentStatus
                    ];
                }
            }
            
            if($final){
                // update stock sheet
                $freeItemIdArr = [];
                foreach($final as $_final){
                    $freeItemIdArr[] = $_final['free_item'];
                    $stock = $this->stockSheetRepo->getById($_final['id']);
                    $stock->setIsReallotted(1);
                    $stock->setReallotatedItemId($_final['free_item']);
                    $stock->setReallotmentTime(date('Y-m-d H:i:s'));
                    $stock->save(); 
                }

                // update allot status 0 to 5 in four month
                $itemId = implode(',', $freeItemIdArr);
                $idOfItemTable = [];
                $itemColl = $this->loomOrderItemRepo->getByItemId($itemId);
                foreach($itemColl as $item){
                    $idOfItemTable[] = $item->getId();
                    $item->setMoveToBag(0);

                    // check item is ontime or delayed
                    
                    if($item->getAllotStatus() != 3) {
                        $dueDate = $item->getDispatchedDate();
                        $todayDate = date('Y-m-d');
                        $dueDateTime = new \DateTime($dueDate);
                        $todayDateTime = new \DateTime($todayDate);
                        $interval = $todayDateTime->diff($dueDateTime)->days * ($todayDateTime <= $dueDateTime ? 1 : -1);
                        $status = ($interval >= 0) ? '1' : '0';

                        $item->setOntimeStatus($status);   
                        $item->setAllotStatus(5);   
                        $item->save();                                         
                    }
                   
                }
                
                // remove realloted item id from vendor cart if they were added in cart by vendor
                $parentId = implode(',', $idOfItemTable);
                $cartItem = $this->vendorCartRepo->getList()->addFieldToFilter('parent_id', ['in', $parentId]);
                $cartItem->walk('delete');

                // estimate btn handel ========

                $result = [
                    'success' => true,
                    'msg' => 'Item are realloted successfully'
                ];
            }
        }catch(\Exception $e){
            $result = [
                'error' => true,
                'msg' => $e->getMessage()
            ];
            $this->logger->info('ReallotItem => '. $e->getMessage());
        }
        return $result;
    }
}