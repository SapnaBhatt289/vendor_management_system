<?php

namespace Loom\VMS\Api;

/**
 * ItemActionRepository Repository Interface
 */
interface ItemActionRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\ItemAction
     */
    public function getById($id);
    /**
     * Save
     *
     * @param \Loom\VMS\Model\ItemAction $subject
     * @return \Loom\VMS\Model\ItemAction
     */
    public function save(\Loom\VMS\Model\ItemAction $subject);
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
     * @param \Loom\VMS\Model\ItemAction $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\ItemAction $subject);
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
     * @return \Loom\VMS\Model\ItemAction
     */
    public function getEmptyModel();
}

