<?php

namespace Loom\VMS\Api;

/**
 * RoughtEstimateRepository Repository Interface
 */
interface RoughtEstimateRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\RoughtEstimate
     */
    public function getById($id);
    /**
     * Save
     *
     * @param \Loom\VMS\Model\RoughtEstimate $subject
     * @return \Loom\VMS\Model\RoughtEstimate
     */
    public function save(\Loom\VMS\Model\RoughtEstimate $subject);
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\ReturnChallan
     */
    public function getList($id);
    /**
     * Delete
     *
     * @param \Loom\VMS\Model\RoughtEstimate $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\RoughtEstimate $subject);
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
     * @return \Loom\VMS\Model\RoughtEstimate
     */
    public function getEmptyModel();

     /**
     * Get by vendorId
     *
     * @param int $vendorId
     * @return \Loom\VMS\Model\RoughtEstimate
     */
    public function getByVendorId($vendorId, $userId);
}

