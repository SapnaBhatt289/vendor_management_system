<?php

namespace Loom\VMS\Api;

/**
 * CommissionRepository Repository Interface
 */
interface CommissionRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\VendorCommission
     */
    public function getById($id);

       /**
     * Get by parent id
     *
     * @param int $parentId
     * @return \Loom\VMS\Model\VendorCommission
     */
    public function getByParentId($parentId);

    /**
     * Save
     *
     * @param \Loom\VMS\Model\VendorCommission $subject
     * @return \Loom\VMS\Model\VendorCommission
     */
    public function save(\Loom\VMS\Model\VendorCommission $subject);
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
     * @param \Loom\VMS\Model\VendorCommission $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\VendorCommission $subject);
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
     * @return \Loom\VMS\Model\VendorCommission
     */
    public function getEmptyModel();
}

