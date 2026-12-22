<?php

namespace Loom\VMS\Api\Data;

/**
 * VendorCommission Model Interface
 */
interface VendorCommissionInterface
{
    public const CREATED_AT = 'created_at';

    public const ID = 'id';

    public const PARENT_ID = 'parent_id';

    public const FROM_DATE = 'from_date';

    public const TO_DATE = 'to_date';

    public const COMMISSION = 'commission';

    public const UPDATED_AT = 'updated_at';

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\VendorCommissionInterface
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
     * @return \Loom\VMS\Api\Data\VendorCommissionInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set ParentId
     *
     * @param int $parentId
     * @return \Loom\VMS\Api\Data\VendorCommissionInterface
     */
    public function setParentId($parentId);
    /**
     * Get ParentId
     *
     * @return int
     */
    public function getParentId();
    /**
     * Set FromDate
     *
     * @param string $fromDate
     * @return \Loom\VMS\Api\Data\VendorCommissionInterface
     */
    public function setFromDate($fromDate);
    /**
     * Get FromDate
     *
     * @return string
     */
    public function getFromDate();
    /**
     * Set ToDate
     *
     * @param string $toDate
     * @return \Loom\VMS\Api\Data\VendorCommissionInterface
     */
    public function setToDate($toDate);
    /**
     * Get ToDate
     *
     * @return string
     */
    public function getToDate();
    /**
     * Set Commission
     *
     * @param float $commission
     * @return \Loom\VMS\Api\Data\VendorCommissionInterface
     */
    public function setCommission($commission);
    /**
     * Get Commission
     *
     * @return float
     */
    public function getCommission();
    /**
     * Set UpdatedAt
     *
     * @param string $updatedAt
     * @return \Loom\VMS\Api\Data\VendorCommissionInterface
     */
    public function setUpdatedAt($updatedAt);
    /**
     * Get UpdatedAt
     *
     * @return string
     */
    public function getUpdatedAt();
}

