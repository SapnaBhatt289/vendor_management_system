<?php

namespace Loom\VMS\Model\Repository;

/**
 * StockSheetRepository Repo Class
 */
class StockSheetRepository implements \Loom\VMS\Api\StockSheetRepositoryInterface
{
    protected $modelFactory = null;

    public $collectionFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\StockSheetFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\StockSheet\CollectionFactory
     * $collectionFactory
     */
    public function __construct(\Loom\VMS\Model\StockSheetFactory $modelFactory, \Loom\VMS\Model\ResourceModel\StockSheet\CollectionFactory $collectionFactory)
    {
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\StockSheet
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
     * Save
     *
     * @param \Loom\VMS\Model\StockSheet $subject
     * @return \Loom\VMS\Model\StockSheet
     */
    public function save(\Loom\VMS\Model\StockSheet $subject)
    {
        try {
            $subject->save();
        } catch (\Exception $exception) {
             throw new \Magento\Framework\Exception\CouldNotSaveException(__($exception->getMessage()));
        }
        return $subject;
    }

     /**
     * Delete
     *
     * @param \Loom\VMS\Model\StockSheet $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\StockSheet $subject)
    {
        try {
            $subject->delete();
        } catch (\Exception $exception) {
            throw new \Magento\Framework\Exception\CouldNotDeleteException(__($exception->getMessage()));
        }
        return true;
    }
    
    /**
     * Delete by id
     *
     * @param int $id
     * @return boolean
     */
    public function deleteById($id)
    {
        return $this->delete($this->getById($id));
    }

    /**
     * Get empty model
     *
     * @return \Loom\VMS\Model\StockSheet
     */
    public function getEmptyModel()
    {
        return $this->modelFactory->create();
    }

    /**
     * GetStockItemCollection function
     *
     * @param int $vendorId
     * @param array $params
     * @return \Loom\VMS\Model\StockSheet
     */
    public function getStockItemCollection($vendorId, $params)
    {
        $idIn = isset($params['id_arr']) ? $params['id_arr'] : '';
        $itemId = isset($params['item_id']) ? $params['item_id'] : '';
        $itemName = isset($params['item_name']) ? $params['item_name'] : '';
        $sku = isset($params['item_sku']) ? $params['item_sku'] : '';
        $reallotable = isset($params['reallotable']) ? $params['reallotable'] : '';
        $reallocated = isset($params['reallocated']) ? $params['reallocated'] : '';
        $dcNo = isset($params['dc_number']) ? $params['dc_number'] : '';
        $invoiceNo = isset($params['invoice_number']) ? $params['invoice_number'] : '';
        $filterDataFrom = isset($filterParam['order_from_date']) ? $filterParam['order_from_date'] : '';
        $filterDataTo = isset($filterParam['order_to_date']) ? $filterParam['order_to_date'] : '';
        $from = null;
        $to = null;
        if ($filterDataTo) {
            $todate = date_create($filterDataTo);
            $to = date_format($todate, 'Y-m-d 23:59:59');
        }
        if ($filterDataFrom) {
            $fromdate = date_create($filterDataFrom);
            $from = date_format($fromdate, 'Y-m-d H:i:s');
        }
        $notShipped = isset($params['not_shipped']) ? $params['not_shipped'] : '';
        $statusFilter = isset($params['status']) ? $params['status'] : '';
        
        $reallotedItemId = isset($params['realloted_itemId']) ? $params['realloted_itemId'] : '';
        $onlyScannedItem = isset($params['scanned_item']) ? $params['scanned_item'] : '';
        

        $collection = $this->collectionFactory->create();

        $returnItemTable = $collection->getTable('loom_vms_return_challan_item');
        $returnTable = $collection->getTable('loom_vms_return_challan');

        $collection->getSelect()->joinLeft(
            ['rci' => $returnItemTable],
            'main_table.id = rci.stock_id',
            [
                'rc_id'
            ]
        );

        $collection->getSelect()->joinLeft(
            ['rc' => $returnTable],
            'rci.rc_id = rc.id',
            [
                'rc_number'
            ]
        );

        $clonedCollection = clone $collection;

        if($vendorId){
            $clonedCollection->addFieldToFilter('main_table.vendor_id', $vendorId);
        }        
        if($idIn){
            $clonedCollection->addFieldToFilter('main_table.id', ['in' => $idIn]);
        }
        if($itemId){
            $clonedCollection->addFieldToFilter('main_table.item_id', ['eq' => $itemId]);
        }
        if($itemName){            
            $clonedCollection->addFieldToFilter('main_table.product_name', ['like' => '%'.$itemName.'%']);
        }
        if($sku){            
            $clonedCollection->addFieldToFilter('main_table.sku', ['like' => '%'.$sku.'%']);
        }
        if($reallotable && $reallotable == 1){
            $clonedCollection->addFieldToFilter('main_table.allotable', ['eq' => 1]);
        } else if($reallotable && $reallotable == 2){
            $clonedCollection->addFieldToFilter('main_table.allotable', ['eq' => 0]);
        }
        if($reallocated && $reallocated == 1){
            $clonedCollection->addFieldToFilter('main_table.is_reallotted', ['eq' => 1]);
        } else if($reallocated && $reallocated == 2){
            $clonedCollection->addFieldToFilter('main_table.is_reallotted', ['eq' => 0]);
        }
        if($dcNo){            
            $clonedCollection->addFieldToFilter('main_table.dc_number', ['like' => '%'.$dcNo.'%']);
        }
        if($invoiceNo){            
            $clonedCollection->addFieldToFilter('main_table.invoice_number', ['like' => '%'.$invoiceNo.'%']);
        }
        if ($from || $to) {
            $dateFilter = [];
            if ($from) {
                $dateFilter['from'] = $from;
            }
            if ($to) {
                $dateFilter['to'] = $to;
            }
            $clonedCollection->addFieldToFilter('main_table.created_at', $dateFilter);
        }
        if($notShipped){
            $clonedCollection->addFieldToFilter('main_table.is_shipped', ['eq' => 0]);
        }
        if($reallotedItemId){
            $clonedCollection->addFieldToFilter('main_table.reallotated_item_id', ['in' => $reallotedItemId]);
        }
        if($onlyScannedItem){
            $clonedCollection->addFieldToFilter('main_table.scanned_at', ['notnull' => true]);
        }
        
        switch ($statusFilter) {
            case 'all_item':
                return $collection;
                break;
            case 'shipped_item':
                $clonedCollection->addFieldToFilter('main_table.is_shipped', ['eq' => 1]);
                break;
            case 'hidden_item':
                $clonedCollection->addFieldToFilter('main_table.hide', ['eq' => 1]);
                break;
            case 'item_to_return':
                $clonedCollection->addFieldToFilter('main_table.hide', ['eq' => 1]);
                $clonedCollection->addFieldToFilter('main_table.allotable', ['eq' => 0]);
                break;
            default :
                $clonedCollection->addFieldToFilter('main_table.hide', ['eq' => 0]); 
                break;
        } 
        

        return $clonedCollection;
    }

    /**
     * Get reallot item data function
     *
     * @return void
     */
    public function getReallotItemData($vendorId)
    {
        $connection = $this->collectionFactory->create()->getResource()->getConnection();

        $query = "
            SELECT 
                ss.id,
                ss.item_id AS stock_item,
                ss.sku,
                ss.size AS stock_item_size,
                lsoi.item_id AS free_item,
                lsoi.product_options,
                lso.shipping_state,
                CASE WHEN ia.item_id IS NOT NULL THEN 1 ELSE 0 END AS is_urgent,
                ia.created_at AS urgent_created_at,
                vv.reallotment_status
            FROM loom_vms_stock_sheet ss
            JOIN loom_sales_order_item lsoi ON ss.sku = lsoi.parent_sku
            JOIN loom_sales_order lso ON lso.id = lsoi.parent_id
            JOIN loom_vms_vendor vv ON vv.id = lsoi.vendor_id
            LEFT JOIN loom_vms_item_action ia 
                ON ia.item_id = lsoi.item_id AND ia.urgent = 1
            WHERE ss.allotable = 1 
                AND ss.is_reallotted = 0 
                AND lsoi.allot_status = 0
        ";

        $bind = [];

        if ($vendorId !== null) {
            $query .= " AND lsoi.vendor_id = :vendor_id";
            $bind['vendor_id'] = $vendorId;
        }

        $query .= " ORDER BY is_urgent DESC, urgent_created_at ASC, lsoi.item_id ASC";

        return $connection->fetchAll($query, $bind);
    }

}

