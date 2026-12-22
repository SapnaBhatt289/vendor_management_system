<?php

namespace Loom\VMS\Api\Data;

/**
 * RoughEstimateHistory Model Interface
 */
interface RoughEstimateHistoryInterface
{
    public const CREATED_AT = 'created_at';

    public const ID = 'id';

    public const VENDOR_ID = 'vendor_id';

    public const RE_NUMBER = 're_number';

    public const ITEM_ID = 'item_id';

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\RoughEstimateHistoryInterface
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
     * @return \Loom\VMS\Api\Data\RoughEstimateHistoryInterface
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
     * @return \Loom\VMS\Api\Data\RoughEstimateHistoryInterface
     */
    public function setVendorId($vendorId);
    /**
     * Get VendorId
     *
     * @return int
     */
    public function getVendorId();
    /**
     * Set ReNumber
     *
     * @param string $reNumber
     * @return \Loom\VMS\Api\Data\RoughEstimateHistoryInterface
     */
    public function setReNumber($reNumber);
    /**
     * Get ReNumber
     *
     * @return string
     */
    public function getReNumber();
    /**
     * Set ItemId
     *
     * @param string $itemId
     * @return \Loom\VMS\Api\Data\RoughEstimateHistoryInterface
     */
    public function setItemId($itemId);
    /**
     * Get ItemId
     *
     * @return string
     */
    public function getItemId();
}

