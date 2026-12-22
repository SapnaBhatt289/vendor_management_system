<?php

namespace Loom\VMS\Api;

/**
 * VendorRepository Repository Interface
 */
interface VendorRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\Vendor
     */
    public function getById($id);

    /**
     * Get by vendorname
     *
     * @param int $vendorname
     * @return \Loom\VMS\Model\Vendor
     */
    public function getVendorName($vendorName);

    /**
     * Save
     *
     * @param \Loom\VMS\Model\Vendor $subject
     * @return \Loom\VMS\Model\Vendor
     */
    public function save(\Loom\VMS\Model\Vendor $subject);
    /**
     * Get list
     *
     * @param array $param
     * @return \Loom\VMS\Model\Vendor
     */
    public function getList($param = []);
    /**
     * Delete
     *
     * @param \Loom\VMS\Model\Vendor $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\Vendor $subject);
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
     * @return \Loom\VMS\Model\Vendor
     */
    public function getEmptyModel();
}

