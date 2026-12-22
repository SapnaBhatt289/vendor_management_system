<?php

namespace Loom\VMS\Api\Data;

/**
 * RoughtEstimate Model Interface
 */
interface RoughtEstimateInterface
{
    public const CREATED_AT = 'created_at';

    public const ID = 'id';

    public const VENDOR_ID = 'vendor_id';

    public const STATUS = 'status';

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\RoughtEstimateInterface
     */
    public function setCreatedAt($createdAt);
    /**
     * Get CreatedAt
     *
     * @return string
     */
    public function getCreatedAt();
    /**
     * Set Id
     *
     * @param int $id
     * @return \Loom\VMS\Api\Data\RoughtEstimateInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set VendorId
     *
     * @param int $vendorId
     * @return \Loom\VMS\Api\Data\RoughtEstimateInterface
     */
    public function setVendorId($vendorId);
    /**
     * Get VendorId
     *
     * @return int
     */
    public function getVendorId();
    /**
     * Set Status
     *
     * @param bool $status
     * @return \Loom\VMS\Api\Data\RoughtEstimateInterface
     */
    public function setStatus($status);
    /**
     * Get Status
     *
     * @return bool
     */
    public function getStatus();
}

