<?php
namespace Loom\VMS\Model;

/**
 * SalesOrderItem Model Class
 */
class SalesOrderItem extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\SalesOrderItemInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_salesorderitem';

    protected $_cacheTag = 'loom_vms_salesorderitem';

    protected $_eventPrefix = 'loom_vms_salesorderitem';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\SalesOrderItem::class);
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
     * Set Id
     *
     * @param int $id
     * @return \Loom\VMS\Model\SalesOrderItemInterface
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
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Model\SalesOrderItemInterface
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
     * Set ParentId
     *
     * @param int $parentId
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setParentId($parentId)
    {
        return $this->setData(self::PARENT_ID, $parentId);
    }

    /**
     * Get ParentId
     *
     * @return int
     */
    public function getParentId()
    {
        return parent::getData(self::PARENT_ID);
    }

    /**
     * Set ItemId
     *
     * @param int $itemId
     * @return \Loom\VMS\Model\SalesOrderItemInterface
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
     * Set ItemLastStatus
     *
     * @param string $itemLastStatus
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setItemLastStatus($itemLastStatus)
    {
        return $this->setData(self::ITEM_LAST_STATUS, $itemLastStatus);
    }

    /**
     * Get ItemLastStatus
     *
     * @return string
     */
    public function getItemLastStatus()
    {
        return parent::getData(self::ITEM_LAST_STATUS);
    }

    /**
     * Set IsShipped
     *
     * @param bool $isShipped
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setIsShipped($isShipped)
    {
        return $this->setData(self::IS_SHIPPED, $isShipped);
    }

    /**
     * Get IsShipped
     *
     * @return bool
     */
    public function getIsShipped()
    {
        return parent::getData(self::IS_SHIPPED);
    }

    /**
     * Set ItemName
     *
     * @param string $itemName
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setItemName($itemName)
    {
        return $this->setData(self::ITEM_NAME, $itemName);
    }

    /**
     * Get ItemName
     *
     * @return string
     */
    public function getItemName()
    {
        return parent::getData(self::ITEM_NAME);
    }

    /**
     * Set Sku
     *
     * @param string $sku
     * @return \Loom\VMS\Model\SalesOrderItemInterface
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
     * Set ParentSku
     *
     * @param string $parentSku
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setParentSku($parentSku)
    {
        return $this->setData(self::PARENT_SKU, $parentSku);
    }

    /**
     * Get ParentSku
     *
     * @return string
     */
    public function getParentSku()
    {
        return parent::getData(self::PARENT_SKU);
    }

    /**
     * Set ProductShortName
     *
     * @param string $productShortName
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setProductShortName($productShortName)
    {
        return $this->setData(self::PRODUCT_SHORT_NAME, $productShortName);
    }

    /**
     * Get ProductShortName
     *
     * @return string
     */
    public function getProductShortName()
    {
        return parent::getData(self::PRODUCT_SHORT_NAME);
    }

    /**
     * Set ProductOptions
     *
     * @param string $productOptions
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setProductOptions($productOptions)
    {
        return $this->setData(self::PRODUCT_OPTIONS, $productOptions);
    }

    /**
     * Get ProductOptions
     *
     * @return string
     */
    public function getProductOptions()
    {
        return parent::getData(self::PRODUCT_OPTIONS);
    }

    /**
     * Set ProductId
     *
     * @param int $productId
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setProductId($productId)
    {
        return $this->setData(self::PRODUCT_ID, $productId);
    }

    /**
     * Get ProductId
     *
     * @return int
     */
    public function getProductId()
    {
        return parent::getData(self::PRODUCT_ID);
    }

    /**
     * Set QtyOrdered
     *
     * @param float $qtyOrdered
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setQtyOrdered($qtyOrdered)
    {
        return $this->setData(self::QTY_ORDERED, $qtyOrdered);
    }

    /**
     * Get QtyOrdered
     *
     * @return float
     */
    public function getQtyOrdered()
    {
        return parent::getData(self::QTY_ORDERED);
    }

    /**
     * Set Price
     *
     * @param float $price
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setPrice($price)
    {
        return $this->setData(self::PRICE, $price);
    }

    /**
     * Get Price
     *
     * @return float
     */
    public function getPrice()
    {
        return parent::getData(self::PRICE);
    }

    /**
     * Set OriginalPrice
     *
     * @param float $originalPrice
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setOriginalPrice($originalPrice)
    {
        return $this->setData(self::ORIGINAL_PRICE, $originalPrice);
    }

    /**
     * Get OriginalPrice
     *
     * @return float
     */
    public function getOriginalPrice()
    {
        return parent::getData(self::ORIGINAL_PRICE);
    }

    /**
     * Set BaseDiscountAmount
     *
     * @param float $baseDiscountAmount
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setBaseDiscountAmount($baseDiscountAmount)
    {
        return $this->setData(self::BASE_DISCOUNT_AMOUNT, $baseDiscountAmount);
    }

    /**
     * Get BaseDiscountAmount
     *
     * @return float
     */
    public function getBaseDiscountAmount()
    {
        return parent::getData(self::BASE_DISCOUNT_AMOUNT);
    }

    /**
     * Set DomesticPrice
     *
     * @param float $domesticPrice
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setDomesticPrice($domesticPrice)
    {
        return $this->setData(self::DOMESTIC_PRICE, $domesticPrice);
    }

    /**
     * Get DomesticPrice
     *
     * @return float
     */
    public function getDomesticPrice()
    {
        return parent::getData(self::DOMESTIC_PRICE);
    }

    /**
     * Set DomesticSpecialPrice
     *
     * @param float $domesticSpecialPrice
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setDomesticSpecialPrice($domesticSpecialPrice)
    {
        return $this->setData(self::DOMESTIC_SPECIAL_PRICE, $domesticSpecialPrice);
    }

    /**
     * Get DomesticSpecialPrice
     *
     * @return float
     */
    public function getDomesticSpecialPrice()
    {
        return parent::getData(self::DOMESTIC_SPECIAL_PRICE);
    }

    /**
     * Set RowTotal
     *
     * @param float $rowTotal
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setRowTotal($rowTotal)
    {
        return $this->setData(self::ROW_TOTAL, $rowTotal);
    }

    /**
     * Get RowTotal
     *
     * @return float
     */
    public function getRowTotal()
    {
        return parent::getData(self::ROW_TOTAL);
    }

    /**
     * Set BaseRowTotal
     *
     * @param float $baseRowTotal
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setBaseRowTotal($baseRowTotal)
    {
        return $this->setData(self::BASE_ROW_TOTAL, $baseRowTotal);
    }

    /**
     * Get BaseRowTotal
     *
     * @return float
     */
    public function getBaseRowTotal()
    {
        return parent::getData(self::BASE_ROW_TOTAL);
    }

    /**
     * Set VendorTp
     *
     * @param float $vendorTp
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setVendorTp($vendorTp)
    {
        return $this->setData(self::VENDOR_TP, $vendorTp);
    }

    /**
     * Get VendorTp
     *
     * @return float
     */
    public function getVendorTp()
    {
        return parent::getData(self::VENDOR_TP);
    }

    /**
     * Set ReturnStatus
     *
     * @param string $returnStatus
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setReturnStatus($returnStatus)
    {
        return $this->setData(self::RETURN_STATUS, $returnStatus);
    }

    /**
     * Get ReturnStatus
     *
     * @return string
     */
    public function getReturnStatus()
    {
        return parent::getData(self::RETURN_STATUS);
    }

    /**
     * Set ReturnDate
     *
     * @param string $returnDate
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setReturnDate($returnDate)
    {
        return $this->setData(self::RETURN_DATE, $returnDate);
    }

    /**
     * Get ReturnDate
     *
     * @return string
     */
    public function getReturnDate()
    {
        return parent::getData(self::RETURN_DATE);
    }

    /**
     * Set HoldStatus
     *
     * @param bool $holdStatus
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setHoldStatus($holdStatus)
    {
        return $this->setData(self::HOLD_STATUS, $holdStatus);
    }

    /**
     * Get HoldStatus
     *
     * @return bool
     */
    public function getHoldStatus()
    {
        return parent::getData(self::HOLD_STATUS);
    }

    /**
     * Set HoldDate
     *
     * @param string $holdDate
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setHoldDate($holdDate)
    {
        return $this->setData(self::HOLD_DATE, $holdDate);
    }

    /**
     * Get HoldDate
     *
     * @return string
     */
    public function getHoldDate()
    {
        return parent::getData(self::HOLD_DATE);
    }

    /**
     * Set DtoReceived
     *
     * @param bool $dtoReceived
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setDtoReceived($dtoReceived)
    {
        return $this->setData(self::DTO_RECEIVED, $dtoReceived);
    }

    /**
     * Get DtoReceived
     *
     * @return bool
     */
    public function getDtoReceived()
    {
        return parent::getData(self::DTO_RECEIVED);
    }

    /**
     * Set DtoReceivedDate
     *
     * @param string $dtoReceivedDate
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setDtoReceivedDate($dtoReceivedDate)
    {
        return $this->setData(self::DTO_RECEIVED_DATE, $dtoReceivedDate);
    }

    /**
     * Get DtoReceivedDate
     *
     * @return string
     */
    public function getDtoReceivedDate()
    {
        return parent::getData(self::DTO_RECEIVED_DATE);
    }

    /**
     * Set RefundedDate
     *
     * @param string $refundedDate
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setRefundedDate($refundedDate)
    {
        return $this->setData(self::REFUNDED_DATE, $refundedDate);
    }

    /**
     * Get RefundedDate
     *
     * @return string
     */
    public function getRefundedDate()
    {
        return parent::getData(self::REFUNDED_DATE);
    }

    /**
     * Set CodAvailable
     *
     * @param bool $codAvailable
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setCodAvailable($codAvailable)
    {
        return $this->setData(self::COD_AVAILABLE, $codAvailable);
    }

    /**
     * Get CodAvailable
     *
     * @return bool
     */
    public function getCodAvailable()
    {
        return parent::getData(self::COD_AVAILABLE);
    }

    /**
     * Set CategoryName
     *
     * @param string $categoryName
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setCategoryName($categoryName)
    {
        return $this->setData(self::CATEGORY_NAME, $categoryName);
    }

    /**
     * Get CategoryName
     *
     * @return string
     */
    public function getCategoryName()
    {
        return parent::getData(self::CATEGORY_NAME);
    }

    /**
     * Set ProductReturnOption
     *
     * @param string $productReturnOption
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setProductReturnOption($productReturnOption)
    {
        return $this->setData(self::PRODUCT_RETURN_OPTION, $productReturnOption);
    }

    /**
     * Get ProductReturnOption
     *
     * @return string
     */
    public function getProductReturnOption()
    {
        return parent::getData(self::PRODUCT_RETURN_OPTION);
    }

    /**
     * Set DispatchInfo
     *
     * @param string $dispatchInfo
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setDispatchInfo($dispatchInfo)
    {
        return $this->setData(self::DISPATCH_INFO, $dispatchInfo);
    }

    /**
     * Get DispatchInfo
     *
     * @return string
     */
    public function getDispatchInfo()
    {
        return parent::getData(self::DISPATCH_INFO);
    }

    /**
     * Set CustomLabelOne
     *
     * @param string $customLabelOne
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setCustomLabelOne($customLabelOne)
    {
        return $this->setData(self::CUSTOM_LABEL_ONE, $customLabelOne);
    }

    /**
     * Get CustomLabelOne
     *
     * @return string
     */
    public function getCustomLabelOne()
    {
        return parent::getData(self::CUSTOM_LABEL_ONE);
    }

    /**
     * Set HsnCode
     *
     * @param string $hsnCode
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setHsnCode($hsnCode)
    {
        return $this->setData(self::HSN_CODE, $hsnCode);
    }

    /**
     * Get HsnCode
     *
     * @return string
     */
    public function getHsnCode()
    {
        return parent::getData(self::HSN_CODE);
    }

    /**
     * Set LoomSku
     *
     * @param string $loomSku
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setLoomSku($loomSku)
    {
        return $this->setData(self::LOOM_SKU, $loomSku);
    }

    /**
     * Get LoomSku
     *
     * @return string
     */
    public function getLoomSku()
    {
        return parent::getData(self::LOOM_SKU);
    }

    /**
     * Set Comment
     *
     * @param string $comment
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setComment($comment)
    {
        return $this->setData(self::COMMENT, $comment);
    }

    /**
     * Get Comment
     *
     * @return string
     */
    public function getComment()
    {
        return parent::getData(self::COMMENT);
    }

    /**
     * Set AtcCreatedAt
     *
     * @param string $atcCreatedAt
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setAtcCreatedAt($atcCreatedAt)
    {
        return $this->setData(self::ATC_CREATED_AT, $atcCreatedAt);
    }

    /**
     * Get AtcCreatedAt
     *
     * @return string
     */
    public function getAtcCreatedAt()
    {
        return parent::getData(self::ATC_CREATED_AT);
    }

    /**
     * Set ExpressShipping
     *
     * @param bool $expressShipping
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setExpressShipping($expressShipping)
    {
        return $this->setData(self::EXPRESS_SHIPPING, $expressShipping);
    }

    /**
     * Get ExpressShipping
     *
     * @return bool
     */
    public function getExpressShipping()
    {
        return parent::getData(self::EXPRESS_SHIPPING);
    }

    /**
     * Set VendorId
     *
     * @param int $vendorId
     * @return \Loom\VMS\Model\SalesOrderItemInterface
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
     * Set VendorName
     *
     * @param string $vendorName
     * @return \Loom\VMS\Model\SalesOrderItemInterface
     */
    public function setVendorName($vendorName)
    {
        return $this->setData(self::VENDOR_NAME, $vendorName);
    }

    /**
     * Get VendorName
     *
     * @return string
     */
    public function getVendorName()
    {
        return parent::getData(self::VENDOR_NAME);
    }
}

