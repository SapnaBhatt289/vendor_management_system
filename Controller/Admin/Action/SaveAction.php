<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Model\Repository\ItemActionRepository;
use Loom\VMS\Helper\StoreConfig;
use Loom\VMS\Helper\Email;
use Loom\VMS\Model\Repository\SalesOrderRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;
use Loom\VMS\Model\Repository\VendorRepository;
use Loom\CoreExtended\Model\ResourceModel\OrderItemPickup\CollectionFactory;
use Loom\CoreExtended\Model\OrderItemPickupFactory;
use Loom\VMS\Model\Repository\StockSheetRepository;
use Loom\VMS\Model\Repository\DeliveryChallanRepository;
use Loom\VMS\Model\DeliveryChallanItemFactory;

class SaveAction extends \Magento\Framework\App\Action\Action
{
    /**
     * @var StoreConfig
     */
    protected $helper;

    /**
     * @var Email
     */
    protected $emailHelper;

    /**
     * @var ItemActionRepository
     */
    protected $itemActionRepo;

     /**
     * @var SalesOrderRepository
     */
    protected $loomOrderRepo;

    /**
     * @var SalesOrderItemRepository
     */
    protected $loomOrderItemRepo;

    /**
     * @var VendorRepository
     */
    protected $vendorRepo;

    /**
     * @var CollectionFactory
     */
    protected $pickupCollFactory;

    /**
     * @var OrderItemPickupFactory
     */
    protected $pickupFactory;

    /**
     * @var StockSheetRepository
     */
    protected $stockSheetRepo;

    /**
     * @var DeliveryChallanRepository
     */
    protected $dcRepo;

    /**
     * @var DeliveryChallanItemFactory
     */
    protected $dcItemFactory;

    /**
     * Construct function
     *
     * @param Context $context
     * @param StoreConfig $helper
     * @param ItemActionRepository|null $itemActionRepo
     * @param SalesOrderRepository|null $loomOrderRepo
     * @param SalesOrderItemRepository|null $loomOrderItemRepo
     * @param VendorRepository|null $vendorRepo
     * @param CollectionFactory|null $pickupCollFactory
     * @param OrderItemPickupFactory|null $pickupFactory
     * @param Email|null $emailHelper
     * @param StockSheetRepository|null $stockSheetRepo
     */
    public function __construct(
        Context $context,
        StoreConfig $helper,
        ItemActionRepository $itemActionRepo = null,
        SalesOrderRepository $loomOrderRepo = null,
        SalesOrderItemRepository $loomOrderItemRepo = null,
        VendorRepository $vendorRepo = null,
        CollectionFactory $pickupCollFactory = null,
        OrderItemPickupFactory $pickupFactory = null,
        Email $emailHelper = null,
        StockSheetRepository $stockSheetRepo = null,
        DeliveryChallanRepository $dcRepo = null,
        DeliveryChallanItemFactory $dcItemFactory = null
    ) {
        $this->helper = $helper;
        $this->itemActionRepo = $itemActionRepo ?? ObjectManager::getInstance()->get(ItemActionRepository::class);
        $this->loomOrderRepo = $loomOrderRepo ?? ObjectManager::getInstance()->get(SalesOrderRepository::class);
        $this->loomOrderItemRepo = $loomOrderItemRepo ?? ObjectManager::getInstance()->get(SalesOrderItemRepository::class);
        $this->vendorRepo = $vendorRepo ?? ObjectManager::getInstance()->get(VendorRepository::class);
        $this->pickupCollFactory = $pickupCollFactory ?? ObjectManager::getInstance()->get(CollectionFactory::class);
        $this->pickupFactory = $pickupFactory ?? ObjectManager::getInstance()->get(OrderItemPickupFactory::class);
        $this->emailHelper = $emailHelper ?? ObjectManager::getInstance()->get(Email::class);
        $this->stockSheetRepo = $stockSheetRepo ?? ObjectManager::getInstance()->get(StockSheetRepository::class);
        $this->dcRepo = $dcRepo ?? ObjectManager::getInstance()->get(DeliveryChallanRepository::class);
        $this->dcItemFactory = $dcItemFactory ?? ObjectManager::getInstance()->get(DeliveryChallanItemFactory::class);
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
            $params = $this->getRequest()->getParams();
            $orderId = $params['order_id'];
            $itemId = $params['item_id'];
            $vendorId = isset($params['vendor_id']) ? $params['vendor_id'] : '';
            $postRemark = isset($params['remarks']) ? $params['remarks'] : '';
            $actionHistory = $params['action_history'];
            unset($params['action_history']);

            $userName = $this->helper->vmsSession->getAdmiName();
            $actionHistory['action_by'] = $userName;
            $params['remarks_added_by'] = $userName;
           
            $coll = $this->itemActionRepo->collectionFactory->create();
            $coll->addFieldToFilter('order_id', $orderId);
            $coll->addFieldToFilter('item_id', $itemId);
            $itemColl = $coll->getFirstItem();

            if($vendorId){
                $vendor = $this->vendorRepo->getById($vendorId);
                $vendorName = $vendor->getVendorName();
                $emailString = $vendor->getEmail();
                $reallotmentStatus = $vendor->getReallotmentStatus();
    
                $params['vendor_name'] = $vendorName;
                $params['vendor_email'] = $emailString;
                $params['reallot_status'] = $reallotmentStatus;
            }
            // save action btn 
            if($itemColl->getId()){
                foreach($coll as $_coll){
                    $history = $_coll->getClickHistory() ? unserialize($_coll->getClickHistory()) : [];
                    if (!is_array($history)) {
                        $history = [];
                    } elseif (isset($history['action'])) {
                        // Case where a single history entry was saved directly as an assoc array
                        $history = [$history];
                    } 
                    $history[] = $actionHistory;
                    $remarks = $_coll->getRemarks();                   
                    $params['click_history'] = serialize($history);
                    if($postRemark){
                        $params['remarks'] = $postRemark;
                    }                   
                    $_coll->addData($params)->save();
                    
                }
            } else {
                $emptyModel = $this->itemActionRepo->getEmptyModel();
                $params['click_history'] = serialize($actionHistory);
                $emptyModel->setData($params)->save();
            }

            $loomOrderItem = $this->loomOrderItemRepo->getByItemId($itemId);

            // if allot btn clicked then update allot_status 4 in 4 month
            $action = $actionHistory['action'];
            if($action == 'allot') {   

                $this->updateAllotStatus($loomOrderItem, 4); 

                 // mark item on hold on click of allot btn if order is internaltional
                if(isset($params['mark_hold']) && $params['mark_hold'] == 1){
                    $this->markOnHold($orderId, $itemId, 1, $loomOrderItem);
                }                                                      
            }

            // if unallot btn clicked then update allot_status 0 in 4 month
            if($action == 'unallot') {

                $this->updateAllotStatus($loomOrderItem, 0); 

                // mark item not-on-hold on click of unallot btn if order is internaltional
                if(isset($params['mark_hold']) && $params['mark_hold'] == 0){
                    $this->markOnHold($orderId, $itemId, 0, $loomOrderItem);
                }  

                // update in stock sheet if allowded by admin
                if(isset($params['add_stock_sheet'])) {
                    $this->saveStockSheet($params);
                }
            }
            
            // send email to vendor
            //  1 = received defected, 2= wrong product, 3 = received after canceletion(RAC), 4 = item not received, 5 = duplicate item received
            // 6 = cancel after shipemt , 7 = allot to another, 8 = can't be fulfill
      
            if(isset($params['item_state'])){
                if(($params['item_state'] == 4 || $params['item_state'] == 1 || $params['item_state'] == 2)){
                
                    $this->sendEmailToVendorForItem($params);

                    // if received defeted or wron product or item not received update allot_status 0 in 4 month                  
                    $this->updateAllotStatus($loomOrderItem, 0);                    
                }
                // update vendor stock sheet
                if($params['item_state'] != 4 && $params['item_state'] != 8) {
                    $this->saveStockSheet($params);
                }               
            }

            $result = [
                'success' => true,               
                'msg' => 'Action added successfully.',
            ];

            // get item data to print stricker
            if($action == 'allot') {   
                $stricker = [];
                $strickerData = $this->loomOrderItemRepo->getStrickerData($itemId);
                foreach($strickerData as $item){
                    $itemOption = $item['product_options'];
                    $options = $this->helper->getProductOption($itemOption);
                    $size = '';
                    if($options['new_size'] != ''){
                        $size = $options['new_size'];
                    } else {
                        $size = $options['old_size'];
                    }
                    $stricker = [
                        'last_name' => $item['customer_lastname'],
                        'product_name' => $item['item_name'],
                        'size' => $size,
                        'sku' => $item['parent_sku'],
                        'item_id' => $itemId,
                        'increment_id' => $item['increment_id'],
                        'order_date' => $item['order_date'],
                        'vendor_name' => $item['vendor_name'],
                        'qty_ordered' => $item['qty_ordered'],
                        'date_time' => date('d/m h:i'),
                        'vendorId' => $item['vendor_id'],
                        'printDate' => date('Y-m-d'),
                        'produt_preview_url' => 'https://theloom.in/productpreview/product/preview?id=' . $item['product_id'],
                    ];
                }
                $result['item_data'] = $stricker;
            }
            
        } catch (\Exception $e) {
            $this->helper->logDataInLogger('admin item action => ' . $e->getMessage());
            $result = [
                'error' => true,
                'msg' => $e->getMessage()
            ];
        }
    
        return $this->resultFactory->create(ResultFactory::TYPE_JSON)->setData($result);
    }
    
    /**
     * Undocumented function
     *
     * @param int $orderId
     * @param int $itemId
     * @param int $holdStatus
     * @return void
     */
    protected function markOnHold($orderId, $itemId, $holdStatus, $loomOrderItem)
    {
        // update data in 4 month 

        $loomOrder = $this->loomOrderRepo->getByOrderId($orderId);
        // $loomOrderItem = $this->loomOrderItemRepo->getByItemId($itemId);
        $parentId = $loomOrder->getId();
        $pickupStatus = 1;
        foreach($loomOrderItem as $item){
            $item->setHoldStatus($holdStatus)->save();
        }
        
        if($holdStatus == 1){
            $loomOrder->setHoldStatus(1)->save();
        }
        if($holdStatus == 0){
            $pickupStatus = 2;
            $itemlist = $this->loomOrderItemRepo->getList();
            $item = $itemlist->addFieldToFilter('parent_id', $parentId);
            $orderHold = 0;
            foreach($item as $_item){
                if($_item->getHoldStatus() == 1){
                    $orderHold = 1;
                    break;
                }
            }
            $loomOrder->setHoldStatus($orderHold)->save();
        }

        // update hold status in pickup
        $pickupColl = $this->pickupCollFactory->create()->addFieldToFilter('item_id', $itemId);
        if($pickupColl){
            foreach($pickupColl as $pickup){
                $pickup->setStatus($pickupStatus)->save();
            }
        } else {
            $pickup = $this->pickupFactory->create();
            $pickup->setData([
                'order_id' => $orderId,
                'item_id' => $itemId,
                'status' => $pickupStatus,
            ]);
            $pickup->save();
        }
    }

    /**
     * Send Email function
     *
     * @param array $params
     * @return void
     */
    protected function sendEmailToVendorForItem($params)
    {
        try {           
            $dcDate = $params['dc_date'];
            $vendorId = $params['vendor_id'];
            $itemImagUrl = $params['img_url'];
            $itemState = $params['item_state'];
                    
            $vendorEmailsRaw = explode(',', $params['vendor_email']);
            $vendorEmail = array_map('trim', $vendorEmailsRaw);

            $emailSub = '';
            $content = '';
           
            switch ($itemState) {
                case '1':
                    $emailSub = 'Defected Item Received - ' . $vendorName;
                    $content = 'Below Item is Received Defected.';
                    break;
                case '2':
                    $emailSub = 'Wrong Product Received - ' . $vendorName;
                    $content = 'Below Item is Wrong Received.';
                    break;
                case '4':
                    $emailSub = 'Item Not Received - ' . $vendorName;
                    $content = 'Below Item is Not Received.';
                    $itemImagUrl = '';
                    break;
            }
            $fromdate = new \DateTime($dcDate);
            $challanDate = $fromdate->format('d M Y');
            $templateVar = [
                'email_subject' => $emailSub,
                'content' => $content,
                'item_id' => $params['item_id'],
                'product_name' => $params['product_name'],
                'sku' => $params['sku'],
                'size' => $params['size'],
                'vendor_name' => $params['vendor_name'],
                'defected_item_url' => $itemImagUrl,
                'dc_number' => $params['dc_number'],
                'invoice_number' => $params['invoice_number'],
                'dc_created_at' => $challanDate
            ];  
            $this->emailHelper->sendEmailToVendorForItem($templateVar, $vendorEmail);
               
        } catch(\Exception $e) {
            $this->helper->logDataInLogger('sendEmailToVendorForItem => '.$e->getMessage());
        }
    }

    /**
     * Save vendor stock function
     *
     * @param array $params
     * @return void
     */
    protected function saveStockSheet($params)
    {
        // check if item allotable (vendor exclude or inculde)
        $allotStatus = $params['reallot_status'] ?? '';
        $status = explode(',', $allotStatus);
        if(in_array('exclude', $status)) {
            $insertData['allotable'] = 0;
        }
        $insertData = [
            'order_id' => $params['order_id'],
            'item_id' => $params['item_id'],
            'vendor_id' => $params['vendor_id'],
            'product_name' => $params['product_name'],
            'sku' => $params['sku'],
            'size' => $params['size'],
            'dc_number' => $params['dc_number'],
            'invoice_number' =>  $params['invoice_number']
        ];
        if(isset($params['item_state']) && $params['item_state'] == 1){
            //  if item defected then mark allotable 0
            $insertData['allotable'] = 0;
        }
        $emptyModel = $this->stockSheetRepo->getEmptyModel();
        $emptyModel->setData($insertData)->save();
    
    }

    /**
     * Update allot status function
     *
     * @param int $itemId
     * @param int $status
     * @return void
     */
    protected function updateAllotStatus($itemColl, $status)
    {
        $item = $itemColl->getFirstItem();
        if($item->getId()){
            $allotStatus = $item->getAllotStatus();
            $itemId = $item->getItemId();
             // item is realloted update challan number in stock sheet
            if($allotStatus == 5) {
                $stockColl = $this->stockSheetRepo->collectionFactory->create()->addFieldToFilter('reallotated_item_id', $itemId);
                $stock = $stockColl->getFirstItem();
                if($stock->getId()){
                    $dcNumber = $stock->getDcNumber();
                    $raNumber = 'RA/'.$dcNumber;
                    $invoiceNumber = $stock->getInvoiceNumber();
                    foreach($stockColl as $_stock){
                        // set reallotment number
                        $_stock->setRaNumber($raNumber)->save();
                    }

                    // add in loom_vms_delivery_challan
                    $dcModel = $this->dcRepo->getEmptyModel();
                    $dcModel->setDcNumber($raNumber)
                        ->setInvoiceNumber($invoiceNumber)
                        ->setItemCount(1)
                        ->setIsReceived(1)
                        ->save();

                    $parentId = $dcModel->getId();
                    // save data in loom_vms_delivery_challan_item
                    if($parentId){
                        $itemOption = $item->getProductOptions();
                        $options = $this->helper->getProductOption($itemOption);
                        $reallotedSize = '';
                        if($options['new_size'] != ''){
                            $reallotedSize = $options['new_size'];
                        } else {
                            $reallotedSize = $options['old_size'];
                        }
                        $childData = [
                            'dc_id' => $parentId,
                            'item_id' => $item->getItemId(),
                            'item_name' => $item->getItemName(),
                            'sku' => $item->getParentSku(),
                            'size' => $reallotedSize,
                            'hsn_code' => $item->getHsnCode(),
                            'qty_ordered' => $item->getQtyOrdered(),
                            'cost_to_loom' => $item->getCostToLoom()
                        ];
                        $this->dcItemFactory->create()->setData($childData)->save();
                    }
                }              
            }
            // check item is ontime or delayed
            $dueDate = $item->getDispatchedDate();
            $todayDate = date('Y-m-d');
            if($status == 4){
                //get challan received date
                $getLastItem = true;
                $dcItem = $this->dcRepo->getItemChallanHistory($itemId, $getLastItem)->getFirstItem();
                $todayDate = $dcItem->getReceivedDate();               
            }        
            $dueDateTime = new \DateTime($dueDate ?? '');
            $todayDateTime = new \DateTime($todayDate ?? '');
            $interval = $todayDateTime->diff($dueDateTime)->days * ($todayDateTime <= $dueDateTime ? 1 : -1);
            $onTimeStatus = ($interval >= 0) ? '1' : '0';   
            $update = [];
            
            if($allotStatus != 3){
                $update['ontime_status'] = $onTimeStatus;
                $update['allot_status'] = $status;
                $loomOrderItem = $this->loomOrderItemRepo->updateAllotStatus($itemId, $update);
            }    
        }    
    }
}
