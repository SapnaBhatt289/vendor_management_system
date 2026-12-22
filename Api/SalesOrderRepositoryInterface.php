<?php

namespace Loom\VMS\Api;

/**
 * SalesOrderRepository Repository Interface
 */
interface SalesOrderRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\SalesOrder
     */
    public function getById($id);
     /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\SalesOrder
     */
    public function getByOrderId($orderId);
    /**
     * Save
     *
     * @param array $data
     * @return \Loom\VMS\Model\SalesOrder
     */
    public function save($data);
    /**
     * Get list
     *
     * @param Magento\Framework\Api\SearchCriteriaInterface $creteria
     * @return Magento\Framework\Api\SearchResults
     */
    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $creteria);
    /**
     * Delete
     *
     * @param \Loom\VMS\Model\SalesOrder $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\SalesOrder $subject);
    /**
     * Delete by id
     *
     * @param int $id
     * @return boolean
     */
    public function deleteById($id);
}

