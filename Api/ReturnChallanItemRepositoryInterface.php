<?php

namespace Loom\VMS\Api;

/**
 * ReturnChallanItemRepository Repository Interface
 */
interface ReturnChallanItemRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\ReturnChallanItem
     */
    public function getById($id);
    /**
     * Save
     *
     * @param \Loom\VMS\Model\ReturnChallanItem $subject
     * @return \Loom\VMS\Model\ReturnChallanItem
     */
    public function save(\Loom\VMS\Model\ReturnChallanItem $subject);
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
     * @param \Loom\VMS\Model\ReturnChallanItem $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\ReturnChallanItem $subject);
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
     * @return \Loom\VMS\Model\ReturnChallanItem
     */
    public function getEmptyModel();
}

