<?php

namespace Loom\VMS\Model\Repository;

/**
 * SalesOrderRepository Repo Class
 */
class SalesOrderRepository implements \Loom\VMS\Api\SalesOrderRepositoryInterface
{
    protected $modelFactory = null;

    protected $collectionFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\SalesOrderFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\SalesOrder\CollectionFactory
     * $collectionFactory
     */
    public function __construct(\Loom\VMS\Model\SalesOrderFactory $modelFactory, \Loom\VMS\Model\ResourceModel\SalesOrder\CollectionFactory $collectionFactory)
    {
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\SalesOrder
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
     * Get by order id
     *
     * @param int $orderId
     * @return \Loom\VMS\Model\SalesOrder
     */
    public function getByOrderId($orderId)
    {
        $model = $this->modelFactory->create()->load($orderId,'order_id');
        return $model;
    }

    /**
     * Save
     *
     * @param array $data
     * @return \Loom\VMS\Model\SalesOrder
     */
    public function save($data)
    {
        try {
            $model = $this->modelFactory->create()->setData($data)->save();
        } catch (\Exception $exception) {
             throw new \Magento\Framework\Exception\CouldNotSaveException(__($exception->getMessage()));
        }
        return $model;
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
     * @param \Loom\VMS\Model\SalesOrder $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\SalesOrder $subject)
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
}

