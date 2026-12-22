<?php

namespace Loom\VMS\Model;

/**
 * SalesOrder Model Class
 */
class SalesOrder extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\SalesOrderInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_SalesOrder';

    protected $_cacheTag = 'loom_vms_SalesOrder';

    protected $_eventPrefix = 'loom_vms_SalesOrder';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\SalesOrder::class);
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
     * @return \Loom\VMS\Model\SalesOrderInterface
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
     * @return \Loom\VMS\Model\SalesOrderInterface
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
     * Set OrderId
     *
     * @param int $orderId
     * @return \Loom\VMS\Model\SalesOrderInterface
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
     * Set IncrementId
     *
     * @param string $incrementId
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setIncrementId($incrementId)
    {
        return $this->setData(self::INCREMENT_ID, $incrementId);
    }

    /**
     * Get IncrementId
     *
     * @return string
     */
    public function getIncrementId()
    {
        return parent::getData(self::INCREMENT_ID);
    }

    /**
     * Set Status
     *
     * @param string $status
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setStatus($status)
    {
        return $this->setData(self::STATUS, $status);
    }

    /**
     * Get Status
     *
     * @return string
     */
    public function getStatus()
    {
        return parent::getData(self::STATUS);
    }

    /**
     * Set OrderDate
     *
     * @param string $orderDate
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setOrderDate($orderDate)
    {
        return $this->setData(self::ORDER_DATE, $orderDate);
    }

    /**
     * Get OrderDate
     *
     * @return string
     */
    public function getOrderDate()
    {
        return parent::getData(self::ORDER_DATE);
    }

    /**
     * Set TotalItemCount
     *
     * @param int $totalItemCount
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setTotalItemCount($totalItemCount)
    {
        return $this->setData(self::TOTAL_ITEM_COUNT, $totalItemCount);
    }

    /**
     * Get TotalItemCount
     *
     * @return int
     */
    public function getTotalItemCount()
    {
        return parent::getData(self::TOTAL_ITEM_COUNT);
    }

    /**
     * Set ParentOrderId
     *
     * @param string $parentOrderId
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setParentOrderId($parentOrderId)
    {
        return $this->setData(self::PARENT_ORDER_ID, $parentOrderId);
    }

    /**
     * Get ParentOrderId
     *
     * @return string
     */
    public function getParentOrderId()
    {
        return parent::getData(self::PARENT_ORDER_ID);
    }

    /**
     * Set VendorIncrementId
     *
     * @param string $vendorIncrementId
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setVendorIncrementId($vendorIncrementId)
    {
        return $this->setData(self::VENDOR_INCREMENT_ID, $vendorIncrementId);
    }

    /**
     * Get VendorIncrementId
     *
     * @return string
     */
    public function getVendorIncrementId()
    {
        return parent::getData(self::VENDOR_INCREMENT_ID);
    }

    /**
     * Set DiscountAmount
     *
     * @param float $discountAmount
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setDiscountAmount($discountAmount)
    {
        return $this->setData(self::DISCOUNT_AMOUNT, $discountAmount);
    }

    /**
     * Get DiscountAmount
     *
     * @return float
     */
    public function getDiscountAmount()
    {
        return parent::getData(self::DISCOUNT_AMOUNT);
    }

    /**
     * Set BaseDiscountAmount
     *
     * @param float $baseDiscountAmount
     * @return \Loom\VMS\Model\SalesOrderInterface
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
     * Set GrandTotal
     *
     * @param float $grandTotal
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setGrandTotal($grandTotal)
    {
        return $this->setData(self::GRAND_TOTAL, $grandTotal);
    }

    /**
     * Get GrandTotal
     *
     * @return float
     */
    public function getGrandTotal()
    {
        return parent::getData(self::GRAND_TOTAL);
    }

    /**
     * Set BaseGrandTotal
     *
     * @param float $baseGrandTotal
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setBaseGrandTotal($baseGrandTotal)
    {
        return $this->setData(self::BASE_GRAND_TOTAL, $baseGrandTotal);
    }

    /**
     * Get BaseGrandTotal
     *
     * @return float
     */
    public function getBaseGrandTotal()
    {
        return parent::getData(self::BASE_GRAND_TOTAL);
    }

    /**
     * Set Subtotal
     *
     * @param float $subtotal
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setSubtotal($subtotal)
    {
        return $this->setData(self::SUBTOTAL, $subtotal);
    }

    /**
     * Get Subtotal
     *
     * @return float
     */
    public function getSubtotal()
    {
        return parent::getData(self::SUBTOTAL);
    }

    /**
     * Set BaseSubtotal
     *
     * @param float $baseSubtotal
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setBaseSubtotal($baseSubtotal)
    {
        return $this->setData(self::BASE_SUBTOTAL, $baseSubtotal);
    }

    /**
     * Get BaseSubtotal
     *
     * @return float
     */
    public function getBaseSubtotal()
    {
        return parent::getData(self::BASE_SUBTOTAL);
    }

    /**
     * Set RewardPointsSpent
     *
     * @param float $rewardPointsSpent
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setRewardPointsSpent($rewardPointsSpent)
    {
        return $this->setData(self::REWARD_POINTS_SPENT, $rewardPointsSpent);
    }

    /**
     * Get RewardPointsSpent
     *
     * @return float
     */
    public function getRewardPointsSpent()
    {
        return parent::getData(self::REWARD_POINTS_SPENT);
    }

    /**
     * Set StoreCredit
     *
     * @param float $storeCredit
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setStoreCredit($storeCredit)
    {
        return $this->setData(self::STORE_CREDIT, $storeCredit);
    }

    /**
     * Get StoreCredit
     *
     * @return float
     */
    public function getStoreCredit()
    {
        return parent::getData(self::STORE_CREDIT);
    }

    /**
     * Set GiftcardAmount
     *
     * @param float $giftcardAmount
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setGiftcardAmount($giftcardAmount)
    {
        return $this->setData(self::GIFTCARD_AMOUNT, $giftcardAmount);
    }

    /**
     * Get GiftcardAmount
     *
     * @return float
     */
    public function getGiftcardAmount()
    {
        return parent::getData(self::GIFTCARD_AMOUNT);
    }

    /**
     * Set PaymentMethod
     *
     * @param string $paymentMethod
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setPaymentMethod($paymentMethod)
    {
        return $this->setData(self::PAYMENT_METHOD, $paymentMethod);
    }

    /**
     * Get PaymentMethod
     *
     * @return string
     */
    public function getPaymentMethod()
    {
        return parent::getData(self::PAYMENT_METHOD);
    }

    /**
     * Set PaymentMethodCode
     *
     * @param string $paymentMethodCode
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setPaymentMethodCode($paymentMethodCode)
    {
        return $this->setData(self::PAYMENT_METHOD_CODE, $paymentMethodCode);
    }

    /**
     * Get PaymentMethodCode
     *
     * @return string
     */
    public function getPaymentMethodCode()
    {
        return parent::getData(self::PAYMENT_METHOD_CODE);
    }

    /**
     * Set BillingName
     *
     * @param string $billingName
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setBillingName($billingName)
    {
        return $this->setData(self::BILLING_NAME, $billingName);
    }

    /**
     * Get BillingName
     *
     * @return string
     */
    public function getBillingName()
    {
        return parent::getData(self::BILLING_NAME);
    }

    /**
     * Set ShippingName
     *
     * @param string $shippingName
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setShippingName($shippingName)
    {
        return $this->setData(self::SHIPPING_NAME, $shippingName);
    }

    /**
     * Get ShippingName
     *
     * @return string
     */
    public function getShippingName()
    {
        return parent::getData(self::SHIPPING_NAME);
    }

    /**
     * Set ShippingCountry
     *
     * @param string $shippingCountry
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setShippingCountry($shippingCountry)
    {
        return $this->setData(self::SHIPPING_COUNTRY, $shippingCountry);
    }

    /**
     * Get ShippingCountry
     *
     * @return string
     */
    public function getShippingCountry()
    {
        return parent::getData(self::SHIPPING_COUNTRY);
    }

    /**
     * Set ShippingState
     *
     * @param string $shippingState
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setShippingState($shippingState)
    {
        return $this->setData(self::SHIPPING_STATE, $shippingState);
    }

    /**
     * Get ShippingState
     *
     * @return string
     */
    public function getShippingState()
    {
        return parent::getData(self::SHIPPING_STATE);
    }

    /**
     * Set ShippingCity
     *
     * @param string $shippingCity
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setShippingCity($shippingCity)
    {
        return $this->setData(self::SHIPPING_CITY, $shippingCity);
    }

    /**
     * Get ShippingCity
     *
     * @return string
     */
    public function getShippingCity()
    {
        return parent::getData(self::SHIPPING_CITY);
    }

    /**
     * Set ShippingZip
     *
     * @param string $shippingZip
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setShippingZip($shippingZip)
    {
        return $this->setData(self::SHIPPING_ZIP, $shippingZip);
    }

    /**
     * Get ShippingZip
     *
     * @return string
     */
    public function getShippingZip()
    {
        return parent::getData(self::SHIPPING_ZIP);
    }

    /**
     * Set ShippingStreet
     *
     * @param string $shippingStreet
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setShippingStreet($shippingStreet)
    {
        return $this->setData(self::SHIPPING_STREET, $shippingStreet);
    }

    /**
     * Get ShippingStreet
     *
     * @return string
     */
    public function getShippingStreet()
    {
        return parent::getData(self::SHIPPING_STREET);
    }

    /**
     * Set ShippingAmount
     *
     * @param float $shippingAmount
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setShippingAmount($shippingAmount)
    {
        return $this->setData(self::SHIPPING_AMOUNT, $shippingAmount);
    }

    /**
     * Get ShippingAmount
     *
     * @return float
     */
    public function getShippingAmount()
    {
        return parent::getData(self::SHIPPING_AMOUNT);
    }

    /**
     * Set BaseShippingAmount
     *
     * @param float $baseShippingAmount
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setBaseShippingAmount($baseShippingAmount)
    {
        return $this->setData(self::BASE_SHIPPING_AMOUNT, $baseShippingAmount);
    }

    /**
     * Get BaseShippingAmount
     *
     * @return float
     */
    public function getBaseShippingAmount()
    {
        return parent::getData(self::BASE_SHIPPING_AMOUNT);
    }

    /**
     * Set ShippingPhoneNumber
     *
     * @param string $shippingPhoneNumber
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setShippingPhoneNumber($shippingPhoneNumber)
    {
        return $this->setData(self::SHIPPING_PHONE_NUMBER, $shippingPhoneNumber);
    }

    /**
     * Get ShippingPhoneNumber
     *
     * @return string
     */
    public function getShippingPhoneNumber()
    {
        return parent::getData(self::SHIPPING_PHONE_NUMBER);
    }

    /**
     * Set CustomerId
     *
     * @param int $customerId
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setCustomerId($customerId)
    {
        return $this->setData(self::CUSTOMER_ID, $customerId);
    }

    /**
     * Get CustomerId
     *
     * @return int
     */
    public function getCustomerId()
    {
        return parent::getData(self::CUSTOMER_ID);
    }

    /**
     * Set CustomerEmail
     *
     * @param string $customerEmail
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setCustomerEmail($customerEmail)
    {
        return $this->setData(self::CUSTOMER_EMAIL, $customerEmail);
    }

    /**
     * Get CustomerEmail
     *
     * @return string
     */
    public function getCustomerEmail()
    {
        return parent::getData(self::CUSTOMER_EMAIL);
    }

    /**
     * Set CustomerLastname
     *
     * @param string $customerLastname
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setCustomerLastname($customerLastname)
    {
        return $this->setData(self::CUSTOMER_LASTNAME, $customerLastname);
    }

    /**
     * Get CustomerLastname
     *
     * @return string
     */
    public function getCustomerLastname()
    {
        return parent::getData(self::CUSTOMER_LASTNAME);
    }

    /**
     * Set IpAddess
     *
     * @param string $ipAddess
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setIpAddess($ipAddess)
    {
        return $this->setData(self::IP_ADDESS, $ipAddess);
    }

    /**
     * Get IpAddess
     *
     * @return string
     */
    public function getIpAddess()
    {
        return parent::getData(self::IP_ADDESS);
    }

    /**
     * Set GiftcardUsed
     *
     * @param bool $giftcardUsed
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setGiftcardUsed($giftcardUsed)
    {
        return $this->setData(self::GIFTCARD_USED, $giftcardUsed);
    }

    /**
     * Get GiftcardUsed
     *
     * @return bool
     */
    public function getGiftcardUsed()
    {
        return parent::getData(self::GIFTCARD_USED);
    }

    /**
     * Set CheckNotes
     *
     * @param bool $checkNotes
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setCheckNotes($checkNotes)
    {
        return $this->setData(self::CHECK_NOTES, $checkNotes);
    }

    /**
     * Get CheckNotes
     *
     * @return bool
     */
    public function getCheckNotes()
    {
        return parent::getData(self::CHECK_NOTES);
    }

    /**
     * Set Outlet
     *
     * @param bool $outlet
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setOutlet($outlet)
    {
        return $this->setData(self::OUTLET, $outlet);
    }

    /**
     * Get Outlet
     *
     * @return bool
     */
    public function getOutlet()
    {
        return parent::getData(self::OUTLET);
    }

    /**
     * Set DollarOrder
     *
     * @param bool $dollarOrder
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setDollarOrder($dollarOrder)
    {
        return $this->setData(self::DOLLAR_ORDER, $dollarOrder);
    }

    /**
     * Get DollarOrder
     *
     * @return bool
     */
    public function getDollarOrder()
    {
        return parent::getData(self::DOLLAR_ORDER);
    }

    /**
     * Set RepeatCustomer
     *
     * @param bool $repeatCustomer
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setRepeatCustomer($repeatCustomer)
    {
        return $this->setData(self::REPEAT_CUSTOMER, $repeatCustomer);
    }

    /**
     * Get RepeatCustomer
     *
     * @return bool
     */
    public function getRepeatCustomer()
    {
        return parent::getData(self::REPEAT_CUSTOMER);
    }

    /**
     * Set StoreId
     *
     * @param int $storeId
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setStoreId($storeId)
    {
        return $this->setData(self::STORE_ID, $storeId);
    }

    /**
     * Get StoreId
     *
     * @return int
     */
    public function getStoreId()
    {
        return parent::getData(self::STORE_ID);
    }

    /**
     * Set CouponCode
     *
     * @param string $couponCode
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setCouponCode($couponCode)
    {
        return $this->setData(self::COUPON_CODE, $couponCode);
    }

    /**
     * Get CouponCode
     *
     * @return string
     */
    public function getCouponCode()
    {
        return parent::getData(self::COUPON_CODE);
    }

    /**
     * Set OrderNotes
     *
     * @param string $orderNotes
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setOrderNotes($orderNotes)
    {
        return $this->setData(self::ORDER_NOTES, $orderNotes);
    }

    /**
     * Get OrderNotes
     *
     * @return string
     */
    public function getOrderNotes()
    {
        return parent::getData(self::ORDER_NOTES);
    }

    /**
     * Set OrderCurrencyCode
     *
     * @param string $orderCurrencyCode
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setOrderCurrencyCode($orderCurrencyCode)
    {
        return $this->setData(self::ORDER_CURRENCY_CODE, $orderCurrencyCode);
    }

    /**
     * Get OrderCurrencyCode
     *
     * @return string
     */
    public function getOrderCurrencyCode()
    {
        return parent::getData(self::ORDER_CURRENCY_CODE);
    }

    /**
     * Set UtmSource
     *
     * @param string $utmSource
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setUtmSource($utmSource)
    {
        return $this->setData(self::UTM_SOURCE, $utmSource);
    }

    /**
     * Get UtmSource
     *
     * @return string
     */
    public function getUtmSource()
    {
        return parent::getData(self::UTM_SOURCE);
    }

    /**
     * Set UtmMedium
     *
     * @param string $utmMedium
     * @return \Loom\VMS\Model\SalesOrderInterface
     */
    public function setUtmMedium($utmMedium)
    {
        return $this->setData(self::UTM_MEDIUM, $utmMedium);
    }

    /**
     * Get UtmMedium
     *
     * @return string
     */
    public function getUtmMedium()
    {
        return parent::getData(self::UTM_MEDIUM);
    }
}

