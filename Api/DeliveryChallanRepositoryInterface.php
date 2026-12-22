<?php

namespace Loom\VMS\Api;

/**
 * DeliveryChallanRepository Repository Interface
 */
interface DeliveryChallanRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\DeliveryChallan
     */
    public function getById($id);

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\DeliveryChallan
     */
    public function getList($id);
    /**
     * Save
     *
     * @param \Loom\VMS\Model\DeliveryChallan $subject
     * @return \Loom\VMS\Model\DeliveryChallan
     */
    public function save(\Loom\VMS\Model\DeliveryChallan $subject);
    /**
     * Get by delivery challan number
     *
     * @param string $dcNumber
     * @return  \Loom\VMS\Model\DeliveryChallan
     */
    public function getByDeliveryChallanNumber($dcNumber);
    /**
     * Mark received
     *
     * @param \Loom\VMS\Model\DeliveryChallan $subject
     * @return boolean
     */
    public function markReceived($ids, $updateData);
    /**
     * Get empty model
     *
     * @return \Loom\VMS\Model\VendorCommission
     */
    public function getEmptyModel();
}

