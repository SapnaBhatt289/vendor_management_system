<?php

namespace Loom\VMS\Model\Repository;

/**
 * VendorLoginRepository Repo Class
 */
class VendorLoginRepository implements \Loom\VMS\Api\VendorLoginRepositoryInterface
{
    protected $modelFactory = null;

    protected $collectionFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\VendorLoginFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\VendorLogin\CollectionFactory
     * $collectionFactory
     */
    public function __construct(\Loom\VMS\Model\VendorLoginFactory $modelFactory, \Loom\VMS\Model\ResourceModel\VendorLogin\CollectionFactory $collectionFactory)
    {
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\VendorLogin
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
     * Get by parent id
     *
     * @param int $parentId
     * @return \Loom\VMS\Model\VendorLogin
     */
    public function getByParentId($parentId)
    {
        $collection = $this->collectionFactory->create()->addFieldToFilter('parent_id', ['eq' => $parentId]);
        return $collection;
    }

    /**
     * Save
     *
     * @param \Loom\VMS\Model\VendorLogin $subject
     * @return \Loom\VMS\Model\VendorLogin
     */
    public function save(\Loom\VMS\Model\VendorLogin $subject)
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
    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $creteria)
    {
        $collection = $this->collectionFactory->create();
        return $collection;
    }

    /**
     * Delete
     *
     * @param \Loom\VMS\Model\VendorLogin $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\VendorLogin $subject)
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
}

