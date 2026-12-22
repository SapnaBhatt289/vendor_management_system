<?php

namespace Loom\VMS\Api\Data;

/**
 * StockSheet Model Interface
 */
interface StockSheetInterface
{
    public const CREATED_AT = 'created_at';

    public const ID = 'id';

    public const VENDOR_ID = 'vendor_id';

    public const ORDER_ID = 'order_id';

    public const ITEM_ID = 'item_id';

    public const PRODUCT_NAME = 'product_name';

    public const SIZE = 'size';

    public const SKU = 'sku';

    public const DC_NUMBER = 'dc_number';

    public const INVOICE_NUMBER = 'invoice_number';

    public const ALLOTABLE = 'allotable';

    public const IS_REALLOTTED = 'is_reallotted';

    public const REALLOTATED_ITEM_ID = 'reallotated_item_id';

    public const UPDATED_AT = 'updated_at';

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\StockSheetInterface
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
     * @return \Loom\VMS\Api\Data\StockSheetInterface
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
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setVendorId($vendorId);
    /**
     * Get VendorId
     *
     * @return int
     */
    public function getVendorId();
    /**
     * Set OrderId
     *
     * @param int $orderId
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setOrderId($orderId);
    /**
     * Get OrderId
     *
     * @return int
     */
    public function getOrderId();
    /**
     * Set ItemId
     *
     * @param int $itemId
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setItemId($itemId);
    /**
     * Get ItemId
     *
     * @return int
     */
    public function getItemId();
    /**
     * Set ProductName
     *
     * @param string $productName
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setProductName($productName);
    /**
     * Get ProductName
     *
     * @return string
     */
    public function getProductName();
    /**
     * Set Size
     *
     * @param string $size
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setSize($size);
    /**
     * Get Size
     *
     * @return string
     */
    public function getSize();
    /**
     * Set Sku
     *
     * @param string $sku
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setSku($sku);
    /**
     * Get Sku
     *
     * @return string
     */
    public function getSku();
    /**
     * Set DcNumber
     *
     * @param string $dcNumber
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setDcNumber($dcNumber);
    /**
     * Get DcNumber
     *
     * @return string
     */
    public function getDcNumber();
    /**
     * Set InvoiceNumber
     *
     * @param string $invoiceNumber
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setInvoiceNumber($invoiceNumber);
    /**
     * Get InvoiceNumber
     *
     * @return string
     */
    public function getInvoiceNumber();
    /**
     * Set Allotable
     *
     * @param bool $allotable
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setAllotable($allotable);
    /**
     * Get Allotable
     *
     * @return bool
     */
    public function getAllotable();
    /**
     * Set IsReallotted
     *
     * @param bool $isReallotted
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setIsReallotted($isReallotted);
    /**
     * Get IsReallotted
     *
     * @return bool
     */
    public function getIsReallotted();
    /**
     * Set ReallotatedItemId
     *
     * @param int $reallotatedItemId
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setReallotatedItemId($reallotatedItemId);
    /**
     * Get ReallotatedItemId
     *
     * @return int
     */
    public function getReallotatedItemId();
    /**
     * Set UpdatedAt
     *
     * @param string $updatedAt
     * @return \Loom\VMS\Api\Data\StockSheetInterface
     */
    public function setUpdatedAt($updatedAt);
    /**
     * Get UpdatedAt
     *
     * @return string
     */
    public function getUpdatedAt();
}

