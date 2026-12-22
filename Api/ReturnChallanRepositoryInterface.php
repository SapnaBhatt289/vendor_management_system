<?php

namespace Loom\VMS\Api;

/**
 * ReturnChallanRepository Repository Interface
 */
interface ReturnChallanRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\ReturnChallan
     */
    public function getById($id);
    /**
     * Save
     *
     * @param \Loom\VMS\Model\ReturnChallan $subject
     * @return \Loom\VMS\Model\ReturnChallan
     */
    public function save(\Loom\VMS\Model\ReturnChallan $subject);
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
     * @param \Loom\VMS\Model\ReturnChallan $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\ReturnChallan $subject);
    /**
     * Delete by id
     *
     * @param int $id
     * @return boolean
     */
    public function deleteById($id);

      /**
     * Get empty model
     *
     * @return \Loom\VMS\Model\ReturnChallan
     */
    public function getEmptyModel();
}

