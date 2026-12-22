<?php

namespace Loom\VMS\Api;

/**
 * VendorLoginRepository Repository Interface
 */
interface VendorLoginRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\VendorLogin
     */
    public function getById($id);

      /**
     * Get by parent id
     *
     * @param int $parentId
     * @return \Loom\VMS\Model\VendorLogin
     */
    public function getByParentId($parentId);

    /**
     * Save
     *
     * @param \Loom\VMS\Model\VendorLogin $subject
     * @return \Loom\VMS\Model\VendorLogin
     */
    public function save(\Loom\VMS\Model\VendorLogin $subject);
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
     * @param \Loom\VMS\Model\VendorLogin $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\VendorLogin $subject);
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
     * @return \Loom\VMS\Model\VendorLogin
     */
    public function getEmptyModel();
}

