<?php

namespace Loom\VMS\Model\Repository;

/**
 * ReturnChallanItemRepository Repo Class
 */
class ReturnChallanItemRepository implements \Loom\VMS\Api\ReturnChallanItemRepositoryInterface
{
    protected $modelFactory = null;

    protected $collectionFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\ReturnChallanItemFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\ReturnChallanItem\CollectionFactory
     * $collectionFactory
     */
    public function __construct(\Loom\VMS\Model\ReturnChallanItemFactory $modelFactory, \Loom\VMS\Model\ResourceModel\ReturnChallanItem\CollectionFactory $collectionFactory)
    {
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\ReturnChallanItem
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
     * @param \Loom\VMS\Model\ReturnChallanItem $subject
     * @return \Loom\VMS\Model\ReturnChallanItem
     */
    public function save(\Loom\VMS\Model\ReturnChallanItem $subject)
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
     * @param \Loom\VMS\Model\ReturnChallanItem $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\ReturnChallanItem $subject)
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
     * @return \Loom\VMS\Model\ReturnChallanItem
     */
    public function getEmptyModel()
    {
        return $this->modelFactory->create();
    }
}

