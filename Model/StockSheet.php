<?php

namespace Loom\VMS\Model;

/**
 * StockSheet Model Class
 */
class StockSheet extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\StockSheetInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_stocksheet';

    protected $_cacheTag = 'loom_vms_stocksheet';

    protected $_eventPrefix = 'loom_vms_stocksheet';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\StockSheet::class);
    }

    /**
     * Load No-Route Indexer.
     *
     * @return $this
     */
    public function noRouteReasons()
    {
        return $this->load(self::NOROUTE_ENTITY_ID, $this->getIdFieldName());
    }

    /**
     * Get identities.
     *
     * @return []
     */
    public function getIdentities()
    {
        return [self::CACHE_TAG.'_'.$this->getId()];
    }

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setCreatedAt($createdAt)
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * Get CreatedAt
     *
     * @return string
     */
    public function getCreatedAt()
    {
        return parent::getData(self::CREATED_AT);
    }

    /**
     * Set Id
     *
     * @param int $id
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setId($id)
    {
        return $this->setData(self::ID, $id);
    }

    /**
     * Get Id
     *
     * @return int
     */
    public function getId()
    {
        return parent::getData(self::ID);
    }

    /**
     * Set VendorId
     *
     * @param int $vendorId
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setVendorId($vendorId)
    {
        return $this->setData(self::VENDOR_ID, $vendorId);
    }

    /**
     * Get VendorId
     *
     * @return int
     */
    public function getVendorId()
    {
        return parent::getData(self::VENDOR_ID);
    }

    /**
     * Set OrderId
     *
     * @param int $orderId
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setOrderId($orderId)
    {
        return $this->setData(self::ORDER_ID, $orderId);
    }

    /**
     * Get OrderId
     *
     * @return int
     */
    public function getOrderId()
    {
        return parent::getData(self::ORDER_ID);
    }

    /**
     * Set ItemId
     *
     * @param int $itemId
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setItemId($itemId)
    {
        return $this->setData(self::ITEM_ID, $itemId);
    }

    /**
     * Get ItemId
     *
     * @return int
     */
    public function getItemId()
    {
        return parent::getData(self::ITEM_ID);
    }

    /**
     * Set ProductName
     *
     * @param string $productName
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setProductName($productName)
    {
        return $this->setData(self::PRODUCT_NAME, $productName);
    }

    /**
     * Get ProductName
     *
     * @return string
     */
    public function getProductName()
    {
        return parent::getData(self::PRODUCT_NAME);
    }

    /**
     * Set Size
     *
     * @param string $size
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setSize($size)
    {
        return $this->setData(self::SIZE, $size);
    }

    /**
     * Get Size
     *
     * @return string
     */
    public function getSize()
    {
        return parent::getData(self::SIZE);
    }

    /**
     * Set Sku
     *
     * @param string $sku
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setSku($sku)
    {
        return $this->setData(self::SKU, $sku);
    }

    /**
     * Get Sku
     *
     * @return string
     */
    public function getSku()
    {
        return parent::getData(self::SKU);
    }

    /**
     * Set DcNumber
     *
     * @param string $dcNumber
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setDcNumber($dcNumber)
    {
        return $this->setData(self::DC_NUMBER, $dcNumber);
    }

    /**
     * Get DcNumber
     *
     * @return string
     */
    public function getDcNumber()
    {
        return parent::getData(self::DC_NUMBER);
    }

    /**
     * Set InvoiceNumber
     *
     * @param string $invoiceNumber
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setInvoiceNumber($invoiceNumber)
    {
        return $this->setData(self::INVOICE_NUMBER, $invoiceNumber);
    }

    /**
     * Get InvoiceNumber
     *
     * @return string
     */
    public function getInvoiceNumber()
    {
        return parent::getData(self::INVOICE_NUMBER);
    }

    /**
     * Set Allotable
     *
     * @param bool $allotable
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setAllotable($allotable)
    {
        return $this->setData(self::ALLOTABLE, $allotable);
    }

    /**
     * Get Allotable
     *
     * @return bool
     */
    public function getAllotable()
    {
        return parent::getData(self::ALLOTABLE);
    }

    /**
     * Set IsReallotted
     *
     * @param bool $isReallotted
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setIsReallotted($isReallotted)
    {
        return $this->setData(self::IS_REALLOTTED, $isReallotted);
    }

    /**
     * Get IsReallotted
     *
     * @return bool
     */
    public function getIsReallotted()
    {
        return parent::getData(self::IS_REALLOTTED);
    }

    /**
     * Set ReallotatedItemId
     *
     * @param int $reallotatedItemId
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setReallotatedItemId($reallotatedItemId)
    {
        return $this->setData(self::REALLOTATED_ITEM_ID, $reallotatedItemId);
    }

    /**
     * Get ReallotatedItemId
     *
     * @return int
     */
    public function getReallotatedItemId()
    {
        return parent::getData(self::REALLOTATED_ITEM_ID);
    }

    /**
     * Set UpdatedAt
     *
     * @param string $updatedAt
     * @return \Loom\VMS\Model\StockSheetInterface
     */
    public function setUpdatedAt($updatedAt)
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }

    /**
     * Get UpdatedAt
     *
     * @return string
     */
    public function getUpdatedAt()
    {
        return parent::getData(self::UPDATED_AT);
    }
}

