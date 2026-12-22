<?php
namespace Loom\VMS\Model\Repository;

/**
 * SalesOrderItemRepository Repo Class
 */
class SalesOrderItemRepository implements \Loom\VMS\Api\SalesOrderItemRepositoryInterface
{
    protected $modelFactory = null;

    protected $collectionFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\SalesOrderItemFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\SalesOrderItem\CollectionFactory
     * $collectionFactory
     */
    public function __construct(\Loom\VMS\Model\SalesOrderItemFactory $modelFactory, \Loom\VMS\Model\ResourceModel\SalesOrderItem\CollectionFactory $collectionFactory)
    {
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\SalesOrderItem
     */
    public function getById($id)
    {
        $model = $this->modelFactory->create()->load($id);
        if (!$model->getId()) {
            throw new \Magento\Framework\Exception\NoSuchEntityException(
                __('The data with the "%1" ID doesn\'t exist.', $id)
            );
        }
        return $model;
    }

      /**
     * Get by itemId
     *
     * @param int $itemId
     * @return \Loom\VMS\Model\SalesOrderItem
     */
    public function getByItemId($itemId)
    {
        $model = $this->collectionFactory->create()
                ->addFieldToFilter('item_id', ['in' => $itemId]);
        return $model;
    }

    /*** Get stricker data
     * @param int $itemId
     */
    public function getStrickerData($itemId)
    {
        $vendorSalesList = $this->collectionFactory->create();
        $vendorSalesList->addFieldToSelect([
            'item_name','parent_sku', 'product_options', 'vendor_name', 'qty_ordered', 'product_id', 'vendor_id'
        ]);
        $vendorSalesList->addFieldToFilter('main_table.item_id', $itemId);
        $loomOrderTable = $vendorSalesList->getTable('loom_sales_order');
        $vendorSalesList->getSelect()->join(
            ['lso' => $loomOrderTable],
            'main_table.parent_id = lso.id',
            [
                'increment_id', 'customer_lastname', 'order_date'
            ]
        );
        return $vendorSalesList;
    }
    /**
     * Save multiple SalesOrderItems in bulk
     *
     * @param \Loom\VMS\Model\SalesOrderItem[] $items
     * @return bool
     * @throws \Magento\Framework\Exception\CouldNotSaveException
     */
    public function insertMultiple(array $items)
    {
        try {
            $resource = $this->modelFactory->create()->getResource(); // Get resource model
            $resource->beginTransaction(); // Start DB transaction
            
            foreach ($items as $itemData) {
                /** @var \Loom\VMS\Model\SalesOrderItem $model */
                $model = $this->modelFactory->create();
                $model->setData($itemData);
                $model->save();
            }

            $resource->commit(); // Commit transaction
        } catch (\Exception $e) {
            // $resource->rollBack(); // Rollback in case of error
            throw new \Magento\Framework\Exception\CouldNotSaveException(__('Error while saving multiple items: %1', $e->getMessage()));
        }
        return true;
    }

    /**
     * Save
     *
     * @param \Loom\VMS\Model\SalesOrderItem $subject
     * @return \Loom\VMS\Model\SalesOrderItem
     */
    public function save(\Loom\VMS\Model\SalesOrderItem $subject)
    {
        try {
            $subject->save();
        } catch (\Exception $exception) {
             throw new \Magento\Framework\Exception\CouldNotSaveException(__($exception->getMessage()));
        }
        return $subject;
    }

    /**
     * Get list
     *
     * @param Magento\Framework\Api\SearchCriteriaInterface $creteria
     * @return Magento\Framework\Api\SearchResults
     */
    public function getList()
    {
        $collection = $this->collectionFactory->create();
        return $collection;
    }

    /**
     * Update allot status
     *
     * @param \Loom\VMS\Model\LoomsalesOrderItem $subject
     * @return boolean
     */
    public function updateAllotStatus($itemIds, $updateData)
    {
        $connection = $this->collectionFactory->create()->getConnection();
        $itemTable = $connection->getTableName('loom_sales_order_item');
        $condition = 'item_id IN ('.$itemIds.')';
        $connection->update($itemTable, $updateData, $condition);
    }

    /**
     * Get order collection item function
     *
     * @param int $vendorId
     * @param array $paramData
     * @return void
     */
    public function getOrderItemCollection($vendorId, $paramData)
    {
        // Initialize filters
        $filterItemId    = isset($paramData['item_id']) ? trim($paramData['item_id']) : '';
        $itemIdArr       = isset($paramData['item_id_arr']) ? $paramData['item_id_arr'] : '';
        $filterSku       = isset($paramData['item_sku']) ? trim($paramData['item_sku']) : '';
        $idOfSalesOrder = isset($paramData['parent_id']) ? trim($paramData['parent_id']) : '';
        $filterDataFrom  = $paramData['order_from_date'] ?? '';
        $filterDataTo    = $paramData['order_to_date'] ?? '';
        $priceFrom  = $paramData['price_from_date'] ?? '';
        $priceTo    = $paramData['price_to_date'] ?? '';
        $loomCostFrom  = $paramData['loom-cost-from'] ?? '';
        $loomCostTo    = $paramData['loom-cost-to'] ?? '';
        $dcFrom  = $paramData['challan-date-from'] ?? '';
        $dcTo   = $paramData['challan-date-to'] ?? '';
        $rcvFrom  = $paramData['receive-date-from'] ?? '';
        $rcvTo = $paramData['receive-date-to'] ?? '';
        $dueDateFrom  = $paramData['due-date-from'] ?? '';
        $dueDateTo = $paramData['due-date-to'] ?? '';
        $dispatchDateFrom  = $paramData['dispatch-date-from'] ?? '';
        $dispatchDateTo = $paramData['dispatch-date-to'] ?? '';

        $status = isset($paramData['status']) ? $paramData['status'] : '';
        $filterChallanNumber = isset($paramData['dc']) ? trim($paramData['dc']) : '';
        if($filterChallanNumber){
            if(urldecode($filterChallanNumber)){
                $filterChallanNumber = urldecode($filterChallanNumber);
            }
        }
        $timeliness = isset($paramData['timeliness']) ? trim($paramData['timeliness']) : '';
          
        // Format date range
        $from = $filterDataFrom ? date('Y-m-d H:i:s', strtotime($filterDataFrom)) : null;
        $to   = $filterDataTo   ? date('Y-m-d 23:59:59', strtotime($filterDataTo)) : null;
    
        $dcDateFrom = $dcFrom ? date('Y-m-d H:i:s', strtotime($dcFrom)) : null;
        $dcDateTo   = $dcTo   ? date('Y-m-d 23:59:59', strtotime($dcTo)) : null;

        $rcvDateFrom = $rcvFrom ? date('Y-m-d H:i:s', strtotime($rcvFrom)) : null;
        $rcvDateTo   = $rcvTo   ? date('Y-m-d 23:59:59', strtotime($rcvTo)) : null;

        $dueFrom = $dueDateFrom ? date('Y-m-d H:i:s', strtotime($dueDateFrom)) : null;
        $dueTo   = $dueDateTo   ? date('Y-m-d 23:59:59', strtotime($dueDateTo)) : null;

        $dispatchFrom = $dispatchDateFrom ? date('Y-m-d H:i:s', strtotime($dispatchDateFrom)) : null;
        $dispatchTo   = $dispatchDateTo   ? date('Y-m-d 23:59:59', strtotime($dispatchDateTo)) : null;

        $itemName = isset($paramData['item_name']) ? trim($paramData['item_name']) : '';
        $lastName = isset($paramData['last_name']) ? trim($paramData['last_name']) : '';

        $vendorSalesList = $this->collectionFactory->create();
    
        $vendorSalesList->addFieldToSelect([
            'id', 'product_id', 'item_id', 'created_at', 'item_name', 'move_to_bag', 'parent_id',
            'parent_sku', 'product_options', 'dispatched_date', 'is_shipped', 'return_status',
            'hsn_code', 'domestic_price', 'cost_to_loom', 'item_last_status', 'refunded_date', 'base_row_total','vendor_id', 'tax_rate', 'allot_status','qty_ordered'
        ]);     
    
        // Apply simple field filters
        if($vendorId){
            $vendorSalesList->addFieldToFilter('main_table.vendor_id', $vendorId);
        }
        if($idOfSalesOrder){
            $vendorSalesList->addFieldToFilter('main_table.parent_id', $idOfSalesOrder);
        }
        if ($filterItemId !== '') {
            $vendorSalesList->addFieldToFilter('main_table.item_id', $filterItemId);
        }
        if($itemIdArr){
            $vendorSalesList->addFieldToFilter('main_table.item_id', ['in' => $itemIdArr]);
        }
        if ($filterSku !== '') {
            $vendorSalesList->addFieldToFilter('main_table.parent_sku', ['like' => '%' . $filterSku . '%']);
        }
        if ($itemName) {
            $vendorSalesList->addFieldToFilter('main_table.item_name', ['like' => '%' . $itemName . '%']);
        }
        if ($lastName) {
            $vendorSalesList->addFieldToFilter('lso.customer_lastname', ['like' => '%' . $lastName . '%']);
        }
        if ($from || $to) {
            $dateFilter = [];
            if ($from) $dateFilter['from'] = $from;
            if ($to)   $dateFilter['to']   = $to;
            $vendorSalesList->addFieldToFilter('main_table.created_at', $dateFilter);
        }
        
        if($priceFrom || $priceTo){
            $priceFilter = [];
            if ($priceFrom) $priceFilter['from'] = $priceFrom;
            if ($priceTo)   $priceFilter['to']   = $priceTo;
            $vendorSalesList->addFieldToFilter('main_table.domestic_price', $priceFilter);
        }

        if($loomCostFrom || $loomCostTo){
            $costFilter = [];
            if ($loomCostFrom) $costFilter['from'] = $loomCostFrom;
            if ($loomCostTo)   $costFilter['to']   = $loomCostTo;
            $vendorSalesList->addFieldToFilter('main_table.cost_to_loom', $costFilter);
        }

        if ($dcDateFrom || $dcDateTo) {
            $dcDateFilter = [];
            if ($dcDateFrom) $dcDateFilter['from'] = $dcDateFrom;
            if ($dcDateTo)   $dcDateFilter['to']   = $dcDateTo;
            $vendorSalesList->addFieldToFilter('ct.created_at', $dcDateFilter);
        }

        if ($rcvDateFrom || $rcvDateTo) {
            $rcvDateFilter = [];
            if ($rcvDateFrom) $rcvDateFilter['from'] = $rcvDateFrom;
            if ($rcvDateTo)   $rcvDateFilter['to']   = $rcvDateTo;
            $vendorSalesList->addFieldToFilter('ct.received_date', $rcvDateFilter);
        }

        if ($dueFrom || $dueTo) {
            $dueDateFilter = [];
            if ($dueFrom) $dueDateFilter['from'] = $dueFrom;
            if ($dueTo)   $dueDateFilter['to']   = $dueTo;
            $vendorSalesList->addFieldToFilter('main_table.dispatched_date', $dueDateFilter);
        }

        if ($dispatchFrom || $dispatchTo) {
            $dispatcDateFilter = [];
            if ($dueFrom) $dispatcDateFilter['from'] = $dueFrom;
            if ($dueTo)   $dispatcDateFilter['to']   = $dueTo;
            $vendorSalesList->addFieldToFilter('ct.dispatch_date', $dispatcDateFilter);
        }

        switch ($status) {
            // case 'pending':
            //     $vendorSalesList->addFieldToFilter('main_table.is_received', ['in' => [2, 3]]);
            //     break;
            case 'in_bag':
                $vendorSalesList->addFieldToFilter('main_table.move_to_bag', 1);
                break;
            case 'ready':
                $vendorSalesList->addFieldToFilter('ct.awb', ['notnull' => true]);
                break;
            case 'defected':
                $vendorSalesList->addFieldToFilter('at.defected_images', ['notnull' => true]);
                break;                    
        } 

        switch ($timeliness) {
            case 'on_time':
                $vendorSalesList->addFieldToFilter('main_table.ontime_status', 1);
                break;
            case 'delayed':
                $vendorSalesList->addFieldToFilter('main_table.ontime_status', 0);
                break;              
        } 

        if($filterChallanNumber){
            $vendorSalesList->addFieldToFilter('ct.dc_number', $filterChallanNumber);
        }
        
        $vendorSalesList->addFieldToFilter('lso.status', ['in' => ['processing', 'complete', 'closed']]);

        // Join order data
        $loomOrderTable = $vendorSalesList->getTable('loom_sales_order');
        $vendorSalesList->getSelect()->join(
            ['lso' => $loomOrderTable],
            'main_table.parent_id = lso.id',
            [
                'increment_id', 'order_id', 'customer_lastname',
                'order_date', 'shipping_city', 'shipping_state', 'shipping_country', 'payment_method_code', 'check_notes',
                'hold_status', 'status'
            ]
        );
        
        $actionTable = $vendorSalesList->getTable('loom_vms_item_action');
        $vendorSalesList->getSelect()->joinLeft(
            ['at' => $actionTable],
            'main_table.item_id = at.item_id',
            [
                'action_id' => 'id', 'remarks','allot','allot_time','urgent','urgent_time','order_view','defected_images','item_state', 'item_state_time'
            ]
        );

        // Subquery for max dc_id per item
        $connection = $vendorSalesList->getConnection();
        $loomChallanItemTable = $vendorSalesList->getTable('loom_vms_delivery_challan_item');
        $subSelect = $connection->select()
            ->from(['ci_sub' => $loomChallanItemTable], [
                'item_id',
                'dc_id' => new \Zend_Db_Expr('MAX(ci_sub.dc_id)')
            ])
            ->group('ci_sub.item_id');
    
        // Join subquery and challan tables
        $vendorSalesList->getSelect()->joinLeft(
            ['ci' => $subSelect],
            'main_table.item_id = ci.item_id',
            ['dc_id']
        );
        $loomChallanTable = $vendorSalesList->getTable('loom_vms_delivery_challan');
        $vendorSalesList->getSelect()->joinLeft(
            ['ct' => $loomChallanTable],
            'ci.dc_id = ct.id',
            ['awb', 'dc_number','invoice_number','dc_created_at' => 'created_at', 'is_received', 'received_date', 'dispatch_date']
        );
    
        // Final ordering
        $vendorSalesList->setOrder('main_table.created_at', 'DESC'); 
        return $vendorSalesList;
    }

  /**
     * Update ontime_status function
     *
     * @param id $vendorId
     */
    public function UpdateOntimeStatus($vendorId)
    {
        $coll = $this->getList();
        $todayDate = date('Y-m-d');
        $itemColl = $coll->addFieldToSelect(['dispatched_date','id'])->addFieldToFilter('vendor_id', ['in', $vendorId])->addFieldToFilter('allot_status', ['in' => [0,1]]);
        foreach($itemColl as $item){
            $dueDate = $item->getDispatchedDate();
            if (!$dueDate) {
                continue; 
            }
            $dueDateTime = new \DateTime($dueDate);
            $todayDateTime = new \DateTime($todayDate);
            $interval = $todayDateTime->diff($dueDateTime)->days * ($todayDateTime <= $dueDateTime ? 1 : -1);
            $onTimeStatus = ($interval >= 0) ? '1' : '0';   
            $item->setOntimeStatus($onTimeStatus)->save();
        }
    }
}

