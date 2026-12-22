<?php
namespace Loom\VMS\Api;

/**
 * SalesOrderItemRepository Repository Interface
 */
interface SalesOrderItemRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\SalesOrderItem
     */
    public function getById($id);
    /**
     * Get by id
     *
     * @param int $itemId
     * @return \Loom\VMS\Model\SalesOrderItem
     */
    public function getByItemId($itemId);
    /**
     * Get by parent id
     *
     * @param array $items
     * @return \Loom\VMS\Model\SalesOrderItem
     */
    public function insertMultiple(array $items);
    /**
     * Save
     *
     * @param \Loom\VMS\Model\SalesOrderItem $subject
     * @return \Loom\VMS\Model\SalesOrderItem
     */
    public function save(\Loom\VMS\Model\SalesOrderItem $subject);
    /**
     * Get list
     *
     * @param Magento\Framework\Api\SearchCriteriaInterface $creteria
     * @return Magento\Framework\Api\SearchResults
     */
    public function getList();
  /**
     * Update allot status
     *
     * @param \Loom\VMS\Model\LoomsalesOrderItem $subject
     * @return boolean
     */
    public function updateAllotStatus($itemIds, $status);

     /**
     * Get order collection item function
     *
     * @param int $vendorId
     * @param array $paramData
     * @return void
     */
    public function getOrderItemCollection($vendorId, $paramData);
}

