<?php

namespace Loom\VMS\Api;

/**
 * VendorCartRepository Repository Interface
 */
interface VendorCartRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\VendorCart
     */
    public function getById($id);

    /**
     * Get by parent id
     *
     * @param int $parentId
     * @return \Loom\VMS\Model\VendorCart
     */
    public function getByParentId($parentId);

    /**
     * Save
     *
     * @param \Loom\VMS\Model\VendorCart $subject
     * @return \Loom\VMS\Model\VendorCart
     */
    public function save(\Loom\VMS\Model\VendorCart $subject);
    /**
     * Get list
     */
    public function getList();
    /**
     * Delete
     *
     * @param \Loom\VMS\Model\VendorCart $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\VendorCart $subject);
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
     * @return \Loom\VMS\Model\VendorCart
     */
    public function getEmptyModel();

    /**
     * Get empty model
     *
     * @return \Loom\VMS\Model\VendorCart
     */
    public function getCartItemCollection($vendorId);

    /**
     * Get empty model
     *
     * @return \Loom\VMS\Model\VendorCart
     */
    public function getitemNotificationCount($vendorId, $param);
}

