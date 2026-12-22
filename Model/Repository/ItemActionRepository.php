<?php

namespace Loom\VMS\Model\Repository;

/**
 * ItemActionRepository Repo Class
 */
class ItemActionRepository implements \Loom\VMS\Api\ItemActionRepositoryInterface
{
    protected $modelFactory = null;

    public $collectionFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\ItemActionFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\ItemAction\CollectionFactory
     * $collectionFactory
     */
    public function __construct(\Loom\VMS\Model\ItemActionFactory $modelFactory, \Loom\VMS\Model\ResourceModel\ItemAction\CollectionFactory $collectionFactory)
    {
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\ItemAction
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
     * @param \Loom\VMS\Model\ItemAction $subject
     * @return \Loom\VMS\Model\ItemAction
     */
    public function save(\Loom\VMS\Model\ItemAction $subject)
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
     * @param \Loom\VMS\Model\ItemAction $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\ItemAction $subject)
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
     * @return \Loom\VMS\Model\ItemAction
     */
    public function getEmptyModel()
    {
        return $this->modelFactory->create();
    }
    /**
     * Get Images function
     *
     * @param int $itemId
     * @return void
     */
    public function getByItemId($itemId)
    {
        $collection = $this->collectionFactory->create()->addFieldToFilter('item_id', $itemId);
        return $collection;
    }
}

