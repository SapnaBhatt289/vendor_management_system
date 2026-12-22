<?php
namespace Loom\VMS\Api\Data;

/**
 * SalesOrderItem Model Interface
 */
interface SalesOrderItemInterface
{
    public const ID = 'id';

    public const CREATED_AT = 'created_at';

    public const PARENT_ID = 'parent_id';

    public const ITEM_ID = 'item_id';

    public const ITEM_LAST_STATUS = 'item_last_status';

    public const IS_SHIPPED = 'is_shipped';

    public const ITEM_NAME = 'item_name';

    public const SKU = 'sku';

    public const PARENT_SKU = 'parent_sku';

    public const PRODUCT_SHORT_NAME = 'product_short_name';

    public const PRODUCT_OPTIONS = 'product_options';

    public const PRODUCT_ID = 'product_id';

    public const QTY_ORDERED = 'qty_ordered';

    public const PRICE = 'price';

    public const ORIGINAL_PRICE = 'original_price';

    public const BASE_DISCOUNT_AMOUNT = 'base_discount_amount';

    public const DOMESTIC_PRICE = 'domestic_price';

    public const DOMESTIC_SPECIAL_PRICE = 'domestic_special_price';

    public const ROW_TOTAL = 'row_total';

    public const BASE_ROW_TOTAL = 'base_row_total';

    public const VENDOR_TP = 'vendor_tp';

    public const RETURN_STATUS = 'return_status';

    public const RETURN_DATE = 'return_date';

    public const HOLD_STATUS = 'hold_status';

    public const HOLD_DATE = 'hold_date';

    public const DTO_RECEIVED = 'dto_received';

    public const DTO_RECEIVED_DATE = 'dto_received_date';

    public const REFUNDED_DATE = 'refunded_date';

    public const COD_AVAILABLE = 'cod_available';

    public const CATEGORY_NAME = 'category_name';

    public const PRODUCT_RETURN_OPTION = 'product_return_option';

    public const DISPATCH_INFO = 'dispatch_info';

    public const CUSTOM_LABEL_ONE = 'custom_label_one';

    public const HSN_CODE = 'hsn_code';

    public const LOOM_SKU = 'loom_sku';

    public const COMMENT = 'comment';

    public const ATC_CREATED_AT = 'atc_created_at';

    public const EXPRESS_SHIPPING = 'express_shipping';

    public const VENDOR_ID = 'vendor_id';

    public const VENDOR_NAME = 'vendor_name';

    /**
     * Set Id
     *
     * @param int $id
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setCreatedAt($createdAt);
    /**
     * Get CreatedAt
     *
     * @return string
     */
    public function getCreatedAt();
    /**
     * Set ParentId
     *
     * @param int $parentId
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setParentId($parentId);
    /**
     * Get ParentId
     *
     * @return int
     */
    public function getParentId();
    /**
     * Set ItemId
     *
     * @param int $itemId
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setItemId($itemId);
    /**
     * Get ItemId
     *
     * @return int
     */
    public function getItemId();
    /**
     * Set ItemLastStatus
     *
     * @param string $itemLastStatus
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setItemLastStatus($itemLastStatus);
    /**
     * Get ItemLastStatus
     *
     * @return string
     */
    public function getItemLastStatus();
    /**
     * Set IsShipped
     *
     * @param bool $isShipped
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setIsShipped($isShipped);
    /**
     * Get IsShipped
     *
     * @return bool
     */
    public function getIsShipped();
    /**
     * Set ItemName
     *
     * @param string $itemName
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setItemName($itemName);
    /**
     * Get ItemName
     *
     * @return string
     */
    public function getItemName();
    /**
     * Set Sku
     *
     * @param string $sku
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setSku($sku);
    /**
     * Get Sku
     *
     * @return string
     */
    public function getSku();
    /**
     * Set ParentSku
     *
     * @param string $parentSku
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setParentSku($parentSku);
    /**
     * Get ParentSku
     *
     * @return string
     */
    public function getParentSku();
    /**
     * Set ProductShortName
     *
     * @param string $productShortName
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setProductShortName($productShortName);
    /**
     * Get ProductShortName
     *
     * @return string
     */
    public function getProductShortName();
    /**
     * Set ProductOptions
     *
     * @param string $productOptions
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setProductOptions($productOptions);
    /**
     * Get ProductOptions
     *
     * @return string
     */
    public function getProductOptions();
    /**
     * Set ProductId
     *
     * @param int $productId
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setProductId($productId);
    /**
     * Get ProductId
     *
     * @return int
     */
    public function getProductId();
    /**
     * Set QtyOrdered
     *
     * @param float $qtyOrdered
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setQtyOrdered($qtyOrdered);
    /**
     * Get QtyOrdered
     *
     * @return float
     */
    public function getQtyOrdered();
    /**
     * Set Price
     *
     * @param float $price
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setPrice($price);
    /**
     * Get Price
     *
     * @return float
     */
    public function getPrice();
    /**
     * Set OriginalPrice
     *
     * @param float $originalPrice
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setOriginalPrice($originalPrice);
    /**
     * Get OriginalPrice
     *
     * @return float
     */
    public function getOriginalPrice();
    /**
     * Set BaseDiscountAmount
     *
     * @param float $baseDiscountAmount
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setBaseDiscountAmount($baseDiscountAmount);
    /**
     * Get BaseDiscountAmount
     *
     * @return float
     */
    public function getBaseDiscountAmount();
    /**
     * Set DomesticPrice
     *
     * @param float $domesticPrice
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setDomesticPrice($domesticPrice);
    /**
     * Get DomesticPrice
     *
     * @return float
     */
    public function getDomesticPrice();
    /**
     * Set DomesticSpecialPrice
     *
     * @param float $domesticSpecialPrice
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setDomesticSpecialPrice($domesticSpecialPrice);
    /**
     * Get DomesticSpecialPrice
     *
     * @return float
     */
    public function getDomesticSpecialPrice();
    /**
     * Set RowTotal
     *
     * @param float $rowTotal
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setRowTotal($rowTotal);
    /**
     * Get RowTotal
     *
     * @return float
     */
    public function getRowTotal();
    /**
     * Set BaseRowTotal
     *
     * @param float $baseRowTotal
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setBaseRowTotal($baseRowTotal);
    /**
     * Get BaseRowTotal
     *
     * @return float
     */
    public function getBaseRowTotal();
    /**
     * Set VendorTp
     *
     * @param float $vendorTp
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setVendorTp($vendorTp);
    /**
     * Get VendorTp
     *
     * @return float
     */
    public function getVendorTp();
    /**
     * Set ReturnStatus
     *
     * @param string $returnStatus
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setReturnStatus($returnStatus);
    /**
     * Get ReturnStatus
     *
     * @return string
     */
    public function getReturnStatus();
    /**
     * Set ReturnDate
     *
     * @param string $returnDate
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setReturnDate($returnDate);
    /**
     * Get ReturnDate
     *
     * @return string
     */
    public function getReturnDate();
    /**
     * Set HoldStatus
     *
     * @param bool $holdStatus
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setHoldStatus($holdStatus);
    /**
     * Get HoldStatus
     *
     * @return bool
     */
    public function getHoldStatus();
    /**
     * Set HoldDate
     *
     * @param string $holdDate
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setHoldDate($holdDate);
    /**
     * Get HoldDate
     *
     * @return string
     */
    public function getHoldDate();
    /**
     * Set DtoReceived
     *
     * @param bool $dtoReceived
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setDtoReceived($dtoReceived);
    /**
     * Get DtoReceived
     *
     * @return bool
     */
    public function getDtoReceived();
    /**
     * Set DtoReceivedDate
     *
     * @param string $dtoReceivedDate
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setDtoReceivedDate($dtoReceivedDate);
    /**
     * Get DtoReceivedDate
     *
     * @return string
     */
    public function getDtoReceivedDate();
    /**
     * Set RefundedDate
     *
     * @param string $refundedDate
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setRefundedDate($refundedDate);
    /**
     * Get RefundedDate
     *
     * @return string
     */
    public function getRefundedDate();
    /**
     * Set CodAvailable
     *
     * @param bool $codAvailable
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setCodAvailable($codAvailable);
    /**
     * Get CodAvailable
     *
     * @return bool
     */
    public function getCodAvailable();
    /**
     * Set CategoryName
     *
     * @param string $categoryName
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setCategoryName($categoryName);
    /**
     * Get CategoryName
     *
     * @return string
     */
    public function getCategoryName();
    /**
     * Set ProductReturnOption
     *
     * @param string $productReturnOption
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setProductReturnOption($productReturnOption);
    /**
     * Get ProductReturnOption
     *
     * @return string
     */
    public function getProductReturnOption();
    /**
     * Set DispatchInfo
     *
     * @param string $dispatchInfo
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setDispatchInfo($dispatchInfo);
    /**
     * Get DispatchInfo
     *
     * @return string
     */
    public function getDispatchInfo();
    /**
     * Set CustomLabelOne
     *
     * @param string $customLabelOne
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setCustomLabelOne($customLabelOne);
    /**
     * Get CustomLabelOne
     *
     * @return string
     */
    public function getCustomLabelOne();
    /**
     * Set HsnCode
     *
     * @param string $hsnCode
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setHsnCode($hsnCode);
    /**
     * Get HsnCode
     *
     * @return string
     */
    public function getHsnCode();
    /**
     * Set LoomSku
     *
     * @param string $loomSku
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setLoomSku($loomSku);
    /**
     * Get LoomSku
     *
     * @return string
     */
    public function getLoomSku();
    /**
     * Set Comment
     *
     * @param string $comment
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setComment($comment);
    /**
     * Get Comment
     *
     * @return string
     */
    public function getComment();
    /**
     * Set AtcCreatedAt
     *
     * @param string $atcCreatedAt
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setAtcCreatedAt($atcCreatedAt);
    /**
     * Get AtcCreatedAt
     *
     * @return string
     */
    public function getAtcCreatedAt();
    /**
     * Set ExpressShipping
     *
     * @param bool $expressShipping
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setExpressShipping($expressShipping);
    /**
     * Get ExpressShipping
     *
     * @return bool
     */
    public function getExpressShipping();
    /**
     * Set VendorId
     *
     * @param int $vendorId
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setVendorId($vendorId);
    /**
     * Get VendorId
     *
     * @return int
     */
    public function getVendorId();
    /**
     * Set VendorName
     *
     * @param string $vendorName
     * @return \Loom\VMS\Api\Data\SalesOrderItemInterface
     */
    public function setVendorName($vendorName);
    /**
     * Get VendorName
     *
     * @return string
     */
    public function getVendorName();
}

