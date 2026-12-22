<?php

namespace Loom\VMS\Model\Repository;

/**
 * ReturnChallanRepository Repo Class
 */
class ReturnChallanRepository implements \Loom\VMS\Api\ReturnChallanRepositoryInterface
{
    protected $modelFactory = null;

    public $collectionFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\ReturnChallanFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\ReturnChallan\CollectionFactory
     * $collectionFactory
     */
    public function __construct(\Loom\VMS\Model\ReturnChallanFactory $modelFactory, \Loom\VMS\Model\ResourceModel\ReturnChallan\CollectionFactory $collectionFactory)
    {
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\ReturnChallan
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
     * @param \Loom\VMS\Model\ReturnChallan $subject
     * @return \Loom\VMS\Model\ReturnChallan
     */
    public function save(\Loom\VMS\Model\ReturnChallan $subject)
    {
        try {
            $subject->save();
        } catch (\Exception $exception) {
             throw new \Magento\Framework\Exception\CouldNotSaveException(__($exception->getMessage()));
        }
        return $subject;
    }

     /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\ReturnChallan
     */
    public function getList($id)
    {
        $connection = $this->collectionFactory->create()->getConnection();
        $challanItemTable = $connection->getTableName('loom_vms_return_challan_item');
        $deliveryChallanTable = $connection->getTableName('loom_vms_return_challan');

        $select = $connection->select()
            ->from(['main_table' => $deliveryChallanTable])
            ->join(
                ['ci' => $challanItemTable],
                'main_table.id = ci.rc_id',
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
                    'dc_number',
                    'invoice_number'
                ]
            )
            ->where('main_table.id = ?', $id);

        return $connection->fetchAll($select);
    }

    /**
     * Delete
     *
     * @param \Loom\VMS\Model\ReturnChallan $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\ReturnChallan $subject)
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
     * @return \Loom\VMS\Model\ReturnChallan
     */
    public function getEmptyModel()
    {
        return $this->modelFactory->create();
    }
}

