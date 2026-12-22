<?php

namespace Loom\VMS\Model\Repository;

/**
 * DeliveryChallanRepository Repo Class
 */
class DeliveryChallanRepository implements \Loom\VMS\Api\DeliveryChallanRepositoryInterface
{
    protected $modelFactory = null;

    public $collectionFactory = null;

    public $dcItemCollFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\DeliveryChallanFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\DeliveryChallan\CollectionFactory
     * $collectionFactory
     */
    public function __construct(
        \Loom\VMS\Model\DeliveryChallanFactory $modelFactory, 
        \Loom\VMS\Model\ResourceModel\DeliveryChallan\CollectionFactory $collectionFactory,
        \Loom\VMS\Model\ResourceModel\DeliveryChallanItem\CollectionFactory $dcItemCollFactory
    ){
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
        $this->dcItemCollFactory = $dcItemCollFactory;
    }

    public function getById($id)
    {
        $model = $this->modelFactory->create()->load($id);
        return $model;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\DeliveryChallan
     */
    public function getList($id)
    {
        $connection = $this->collectionFactory->create()->getConnection();
        $challanItemTable = $connection->getTableName('loom_vms_delivery_challan_item');
        $deliveryChallanTable = $connection->getTableName('loom_vms_delivery_challan');

        $select = $connection->select()
            ->from(['main_table' => $deliveryChallanTable])
            ->join(
                ['ci' => $challanItemTable],
                'main_table.id = ci.dc_id',
                [
                    'item_id',
                    'item_name',
                    'hsn_code',
                    'qty_ordered',
                    'cost_to_loom',
                    'taxable_amt',
                    'cgst_rate',
                    'cgst_amt',
                    'sgst_rate',
                    'sgst_amt',
                    'igst_rate',
                    'igst_amt',
                    'invoice_amt',
                ]
            )
            ->where('main_table.id IN (?)', $id);

        return $connection->fetchAll($select);
    }

    /**
     * Save
     *
     * @param \Loom\VMS\Model\DeliveryChallan $subject
     * @return \Loom\VMS\Model\DeliveryChallan
     */
    public function save(\Loom\VMS\Model\DeliveryChallan $subject)
    {
        try {
            $subject->save();
        } catch (\Exception $exception) {
             throw new \Magento\Framework\Exception\CouldNotSaveException(__($exception->getMessage()));
        }
        return $subject;
    }

   /**
     * Get by delivery challan number
     *
     * @param string $dcNumber
     * @return  \Loom\VMS\Model\DeliveryChallan
     */
    public function getByDeliveryChallanNumber($dcNumber)
    {
        $collection = $this->collectionFactory->create()->addFieldToFilter('dc_number', ['like', $dcNumber]);
        return $collection;
    }

    /**
     * Mark received
     *
     * @param \Loom\VMS\Model\DeliveryChallan $subject
     * @return boolean
     */
    public function markReceived($ids, $update)
    {
        $connection = $this->collectionFactory->create()->getConnection();
        $deliveryChallanTable = $connection->getTableName('loom_vms_delivery_challan');
        $condition = 'id IN ('.$ids.')';
        $connection->update($deliveryChallanTable, $update, $condition);
    }

    /**
     * Get empty model
     *
     * @return \Loom\VMS\Model\DeliveryChallan
     */
    public function getEmptyModel()
    {
        return $this->modelFactory->create();
    }

    /**
     * Get Item Challan History function
     *
     * @param int $itemId
     * @return void
     */
    public function getItemChallanHistory($itemId, $getLastItem = false)
    {
        $itemColl = $this->dcItemCollFactory->create()->addFieldToFilter('item_id', $itemId);
        $dcTable = $itemColl->getTable('loom_vms_delivery_challan');
        $itemColl->getSelect()->join(
            ['dc' => $dcTable],
            'main_table.dc_id = dc.id',
            [
                'dc_number', 'created_at', 'is_received', 'dispatch_date', 'awb', 'received_date'
            ]
        );
        if($getLastItem){
            $itemColl->addFieldToFilter('is_received', 1);
            $itemColl->getSelect()->order('dc.created_at DESC')
            ->limit(1);
        }
        return $itemColl;
    }
}

