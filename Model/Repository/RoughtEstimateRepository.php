<?php

namespace Loom\VMS\Model\Repository;

/**
 * RoughtEstimateRepository Repo Class
 */
class RoughtEstimateRepository implements \Loom\VMS\Api\RoughtEstimateRepositoryInterface
{
    protected $modelFactory = null;

    protected $collectionFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\RoughtEstimateFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\RoughtEstimate\CollectionFactory
     * $collectionFactory
     */
    public function __construct(\Loom\VMS\Model\RoughtEstimateFactory $modelFactory, \Loom\VMS\Model\ResourceModel\RoughtEstimate\CollectionFactory $collectionFactory)
    {
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\RoughtEstimate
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
     * @param \Loom\VMS\Model\RoughtEstimate $subject
     * @return \Loom\VMS\Model\RoughtEstimate
     */
    public function save(\Loom\VMS\Model\RoughtEstimate $subject)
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
        $challanItemTable = $connection->getTableName('loom_vms_rough_estimate_item');
        $deliveryChallanTable = $connection->getTableName('loom_vms_rough_estimate');

        $select = $connection->select()
            ->from(['main_table' => $deliveryChallanTable])
            ->join(
                ['ci' => $challanItemTable],
                'main_table.id = ci.re_id',
                [
                    'item_id',
                    'item_name',
                    'hsn_code',
                    'sku',
                    'size',
                    'qty_ordered',
                    'cost_to_loom',
                    'taxable_amt',
                    'cgst_rate',
                    'cgst_amt',
                    'sgst_rate',
                    'sgst_amt',
                    'igst_rate',
                    'igst_amt',
                    'invoice_amt'
                ]
            )
            ->where('main_table.id = ?', $id);

        return $connection->fetchAll($select);
    }

    /**
     * Delete
     *
     * @param \Loom\VMS\Model\RoughtEstimate $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\RoughtEstimate $subject)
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
     * @return \Loom\VMS\Model\RoughtEstimate
     */
    public function getEmptyModel()
    {
        return $this->modelFactory->create();
    }

    /**
     * Get By vendor id
     *
     * @return \Loom\VMS\Model\RoughtEstimate
     */
    public function getByVendorId($vendorId, $userId)
    {
        $collection = $this->collectionFactory->create()
        ->addFieldToFilter('vendor_id', $vendorId);
        if($userId){
            $collection->addFieldToFilter('user_id', $userId);
        }
        return $collection;
    }
}

