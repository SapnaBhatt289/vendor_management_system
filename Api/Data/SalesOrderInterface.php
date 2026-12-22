<?php

namespace Loom\VMS\Api\Data;

/**
 * SalesOrder Model Interface
 */
interface SalesOrderInterface
{
    public const ID = 'id';

    public const CREATED_AT = 'created_at';

    public const ORDER_ID = 'order_id';

    public const INCREMENT_ID = 'increment_id';

    public const STATUS = 'status';

    public const ORDER_DATE = 'order_date';

    public const TOTAL_ITEM_COUNT = 'total_item_count';

    public const PARENT_ORDER_ID = 'parent_order_id';

    public const VENDOR_INCREMENT_ID = 'vendor_increment_id';

    public const DISCOUNT_AMOUNT = 'discount_amount';

    public const BASE_DISCOUNT_AMOUNT = 'base_discount_amount';

    public const GRAND_TOTAL = 'grand_total';

    public const BASE_GRAND_TOTAL = 'base_grand_total';

    public const SUBTOTAL = 'subtotal';

    public const BASE_SUBTOTAL = 'base_subtotal';

    public const REWARD_POINTS_SPENT = 'reward_points_spent';

    public const STORE_CREDIT = 'store_credit';

    public const GIFTCARD_AMOUNT = 'giftcard_amount';

    public const PAYMENT_METHOD = 'payment_method';

    public const PAYMENT_METHOD_CODE = 'payment_method_code';

    public const BILLING_NAME = 'billing_name';

    public const SHIPPING_NAME = 'shipping_name';

    public const SHIPPING_COUNTRY = 'shipping_country';

    public const SHIPPING_STATE = 'shipping_state';

    public const SHIPPING_CITY = 'shipping_city';

    public const SHIPPING_ZIP = 'shipping_zip';

    public const SHIPPING_STREET = 'shipping_street';

    public const SHIPPING_AMOUNT = 'shipping_amount';

    public const BASE_SHIPPING_AMOUNT = 'base_shipping_amount';

    public const SHIPPING_PHONE_NUMBER = 'shipping_phone_number';

    public const CUSTOMER_ID = 'customer_id';

    public const CUSTOMER_EMAIL = 'customer_email';

    public const CUSTOMER_LASTNAME = 'customer_lastname';

    public const IP_ADDESS = 'ip_addess';

    public const GIFTCARD_USED = 'giftcard_used';

    public const CHECK_NOTES = 'check_notes';

    public const OUTLET = 'outlet';

    public const DOLLAR_ORDER = 'dollar_order';

    public const REPEAT_CUSTOMER = 'repeat_customer';

    public const STORE_ID = 'store_id';

    public const COUPON_CODE = 'coupon_code';

    public const ORDER_NOTES = 'order_notes';

    public const ORDER_CURRENCY_CODE = 'order_currency_code';

    public const UTM_SOURCE = 'utm_source';

    public const UTM_MEDIUM = 'utm_medium';

    /**
     * Set Id
     *
     * @param int $id
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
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
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setCreatedAt($createdAt);
    /**
     * Get CreatedAt
     *
     * @return string
     */
    public function getCreatedAt();
    /**
     * Set OrderId
     *
     * @param int $orderId
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setOrderId($orderId);
    /**
     * Get OrderId
     *
     * @return int
     */
    public function getOrderId();
    /**
     * Set IncrementId
     *
     * @param string $incrementId
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setIncrementId($incrementId);
    /**
     * Get IncrementId
     *
     * @return string
     */
    public function getIncrementId();
    /**
     * Set Status
     *
     * @param string $status
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setStatus($status);
    /**
     * Get Status
     *
     * @return string
     */
    public function getStatus();
    /**
     * Set OrderDate
     *
     * @param string $orderDate
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setOrderDate($orderDate);
    /**
     * Get OrderDate
     *
     * @return string
     */
    public function getOrderDate();
    /**
     * Set TotalItemCount
     *
     * @param int $totalItemCount
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setTotalItemCount($totalItemCount);
    /**
     * Get TotalItemCount
     *
     * @return int
     */
    public function getTotalItemCount();
    /**
     * Set ParentOrderId
     *
     * @param string $parentOrderId
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setParentOrderId($parentOrderId);
    /**
     * Get ParentOrderId
     *
     * @return string
     */
    public function getParentOrderId();
    /**
     * Set VendorIncrementId
     *
     * @param string $vendorIncrementId
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setVendorIncrementId($vendorIncrementId);
    /**
     * Get VendorIncrementId
     *
     * @return string
     */
    public function getVendorIncrementId();
    /**
     * Set DiscountAmount
     *
     * @param float $discountAmount
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setDiscountAmount($discountAmount);
    /**
     * Get DiscountAmount
     *
     * @return float
     */
    public function getDiscountAmount();
    /**
     * Set BaseDiscountAmount
     *
     * @param float $baseDiscountAmount
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setBaseDiscountAmount($baseDiscountAmount);
    /**
     * Get BaseDiscountAmount
     *
     * @return float
     */
    public function getBaseDiscountAmount();
    /**
     * Set GrandTotal
     *
     * @param float $grandTotal
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setGrandTotal($grandTotal);
    /**
     * Get GrandTotal
     *
     * @return float
     */
    public function getGrandTotal();
    /**
     * Set BaseGrandTotal
     *
     * @param float $baseGrandTotal
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setBaseGrandTotal($baseGrandTotal);
    /**
     * Get BaseGrandTotal
     *
     * @return float
     */
    public function getBaseGrandTotal();
    /**
     * Set Subtotal
     *
     * @param float $subtotal
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setSubtotal($subtotal);
    /**
     * Get Subtotal
     *
     * @return float
     */
    public function getSubtotal();
    /**
     * Set BaseSubtotal
     *
     * @param float $baseSubtotal
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setBaseSubtotal($baseSubtotal);
    /**
     * Get BaseSubtotal
     *
     * @return float
     */
    public function getBaseSubtotal();
    /**
     * Set RewardPointsSpent
     *
     * @param float $rewardPointsSpent
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setRewardPointsSpent($rewardPointsSpent);
    /**
     * Get RewardPointsSpent
     *
     * @return float
     */
    public function getRewardPointsSpent();
    /**
     * Set StoreCredit
     *
     * @param float $storeCredit
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setStoreCredit($storeCredit);
    /**
     * Get StoreCredit
     *
     * @return float
     */
    public function getStoreCredit();
    /**
     * Set GiftcardAmount
     *
     * @param float $giftcardAmount
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setGiftcardAmount($giftcardAmount);
    /**
     * Get GiftcardAmount
     *
     * @return float
     */
    public function getGiftcardAmount();
    /**
     * Set PaymentMethod
     *
     * @param string $paymentMethod
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setPaymentMethod($paymentMethod);
    /**
     * Get PaymentMethod
     *
     * @return string
     */
    public function getPaymentMethod();
    /**
     * Set PaymentMethodCode
     *
     * @param string $paymentMethodCode
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setPaymentMethodCode($paymentMethodCode);
    /**
     * Get PaymentMethodCode
     *
     * @return string
     */
    public function getPaymentMethodCode();
    /**
     * Set BillingName
     *
     * @param string $billingName
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setBillingName($billingName);
    /**
     * Get BillingName
     *
     * @return string
     */
    public function getBillingName();
    /**
     * Set ShippingName
     *
     * @param string $shippingName
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setShippingName($shippingName);
    /**
     * Get ShippingName
     *
     * @return string
     */
    public function getShippingName();
    /**
     * Set ShippingCountry
     *
     * @param string $shippingCountry
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setShippingCountry($shippingCountry);
    /**
     * Get ShippingCountry
     *
     * @return string
     */
    public function getShippingCountry();
    /**
     * Set ShippingState
     *
     * @param string $shippingState
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setShippingState($shippingState);
    /**
     * Get ShippingState
     *
     * @return string
     */
    public function getShippingState();
    /**
     * Set ShippingCity
     *
     * @param string $shippingCity
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setShippingCity($shippingCity);
    /**
     * Get ShippingCity
     *
     * @return string
     */
    public function getShippingCity();
    /**
     * Set ShippingZip
     *
     * @param string $shippingZip
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setShippingZip($shippingZip);
    /**
     * Get ShippingZip
     *
     * @return string
     */
    public function getShippingZip();
    /**
     * Set ShippingStreet
     *
     * @param string $shippingStreet
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setShippingStreet($shippingStreet);
    /**
     * Get ShippingStreet
     *
     * @return string
     */
    public function getShippingStreet();
    /**
     * Set ShippingAmount
     *
     * @param float $shippingAmount
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setShippingAmount($shippingAmount);
    /**
     * Get ShippingAmount
     *
     * @return float
     */
    public function getShippingAmount();
    /**
     * Set BaseShippingAmount
     *
     * @param float $baseShippingAmount
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setBaseShippingAmount($baseShippingAmount);
    /**
     * Get BaseShippingAmount
     *
     * @return float
     */
    public function getBaseShippingAmount();
    /**
     * Set ShippingPhoneNumber
     *
     * @param string $shippingPhoneNumber
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setShippingPhoneNumber($shippingPhoneNumber);
    /**
     * Get ShippingPhoneNumber
     *
     * @return string
     */
    public function getShippingPhoneNumber();
    /**
     * Set CustomerId
     *
     * @param int $customerId
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setCustomerId($customerId);
    /**
     * Get CustomerId
     *
     * @return int
     */
    public function getCustomerId();
    /**
     * Set CustomerEmail
     *
     * @param string $customerEmail
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setCustomerEmail($customerEmail);
    /**
     * Get CustomerEmail
     *
     * @return string
     */
    public function getCustomerEmail();
    /**
     * Set CustomerLastname
     *
     * @param string $customerLastname
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setCustomerLastname($customerLastname);
    /**
     * Get CustomerLastname
     *
     * @return string
     */
    public function getCustomerLastname();
    /**
     * Set IpAddess
     *
     * @param string $ipAddess
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setIpAddess($ipAddess);
    /**
     * Get IpAddess
     *
     * @return string
     */
    public function getIpAddess();
    /**
     * Set GiftcardUsed
     *
     * @param bool $giftcardUsed
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setGiftcardUsed($giftcardUsed);
    /**
     * Get GiftcardUsed
     *
     * @return bool
     */
    public function getGiftcardUsed();
    /**
     * Set CheckNotes
     *
     * @param bool $checkNotes
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setCheckNotes($checkNotes);
    /**
     * Get CheckNotes
     *
     * @return bool
     */
    public function getCheckNotes();
    /**
     * Set Outlet
     *
     * @param bool $outlet
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setOutlet($outlet);
    /**
     * Get Outlet
     *
     * @return bool
     */
    public function getOutlet();
    /**
     * Set DollarOrder
     *
     * @param bool $dollarOrder
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setDollarOrder($dollarOrder);
    /**
     * Get DollarOrder
     *
     * @return bool
     */
    public function getDollarOrder();
    /**
     * Set RepeatCustomer
     *
     * @param bool $repeatCustomer
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setRepeatCustomer($repeatCustomer);
    /**
     * Get RepeatCustomer
     *
     * @return bool
     */
    public function getRepeatCustomer();
    /**
     * Set StoreId
     *
     * @param int $storeId
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setStoreId($storeId);
    /**
     * Get StoreId
     *
     * @return int
     */
    public function getStoreId();
    /**
     * Set CouponCode
     *
     * @param string $couponCode
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setCouponCode($couponCode);
    /**
     * Get CouponCode
     *
     * @return string
     */
    public function getCouponCode();
    /**
     * Set OrderNotes
     *
     * @param string $orderNotes
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setOrderNotes($orderNotes);
    /**
     * Get OrderNotes
     *
     * @return string
     */
    public function getOrderNotes();
    /**
     * Set OrderCurrencyCode
     *
     * @param string $orderCurrencyCode
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setOrderCurrencyCode($orderCurrencyCode);
    /**
     * Get OrderCurrencyCode
     *
     * @return string
     */
    public function getOrderCurrencyCode();
    /**
     * Set UtmSource
     *
     * @param string $utmSource
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setUtmSource($utmSource);
    /**
     * Get UtmSource
     *
     * @return string
     */
    public function getUtmSource();
    /**
     * Set UtmMedium
     *
     * @param string $utmMedium
     * @return \Loom\VMS\Api\Data\SalesOrderInterface
     */
    public function setUtmMedium($utmMedium);
    /**
     * Get UtmMedium
     *
     * @return string
     */
    public function getUtmMedium();
}

