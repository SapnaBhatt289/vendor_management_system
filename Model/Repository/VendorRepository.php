<?php

namespace Loom\VMS\Model\Repository;

/**
 * VendorRepository Repo Class
 */
class VendorRepository implements \Loom\VMS\Api\VendorRepositoryInterface
{
    protected $modelFactory = null;

    protected $collectionFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\VendorFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\Vendor\CollectionFactory $collectionFactory
     */
    public function __construct(\Loom\VMS\Model\VendorFactory $modelFactory, \Loom\VMS\Model\ResourceModel\Vendor\CollectionFactory $collectionFactory)
    {
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\Vendor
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
     * Get by vendorname
     *
     * @param int $vendorname
     * @return \Loom\VMS\Model\Vendor
     */
    public function getVendorName($vendorname)
    {
        $model = $this->collectionFactory->create()->addFieldToFilter('vendor_name', ['like' => '%' . $vendorname . '%'])->getFirstItem();
        return $model;
    }

    /**
     * Save
     *
     * @param \Loom\VMS\Model\Vendor $subject
     * @return \Loom\VMS\Model\Vendor
     */
    public function save(\Loom\VMS\Model\Vendor $subject)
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
     * @param array $param
     * @return \Loom\VMS\Model\Vendor
     */
    public function getList($param = [])
    {
        $vendorname = isset($param['vendor_name']) ? $param['vendor_name'] : "";
        $id = isset($param['vendor_id']) ? $param['vendor_id'] : "";

        $collection = $this->collectionFactory->create();
        if($id){
            $collection->addFieldToFilter('id', $id);
        }
        if($vendorname){
            $collection->addFieldToFilter('vendor_name', ['like', $vendorname]);
        }
        return $collection;
    }

    /**
     * Delete
     *
     * @param \Loom\VMS\Model\Vendor $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\Vendor $subject)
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
     * @return \Loom\VMS\Model\Vendor
     */
    public function getEmptyModel()
    {
        return $this->modelFactory->create();
    }

    /**
     * Undocumented function
     *
     * @param int $venorId
     * @return void
     */
    public function updateOntimeDate($venorId)
    {
        $connection = $this->collectionFactory->create()->getConnection();
        $vendorTbl = $connection->getTableName('loom_vms_vendor');
        $update = [
            'ontime_updated_at' => date('Y-m-d')
        ];
        $condition = 'id IN ('.$venorId.')';
        $connection->update($vendorTbl, $update, $condition);
    }
}

