<?php

namespace Loom\VMS\Model;

/**
 * Vendor Model Class
 */
class Vendor extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\VendorInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_vendor';

    protected $_cacheTag = 'loom_vms_vendor';

    protected $_eventPrefix = 'loom_vms_vendor';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\Vendor::class);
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
     * @return \Loom\VMS\Model\VendorInterface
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
     * Set VendorName
     *
     * @param string $vendorName
     * @return \Loom\VMS\Model\VendorInterface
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

    /**
     * Set VendorOptionId
     *
     * @param int $vendorOptionId
     * @return \Loom\VMS\Model\VendorInterface
     */
    public function setVendorOptionId($vendorOptionId)
    {
        return $this->setData(self::VENDOR_OPTION_ID, $vendorOptionId);
    }

    /**
     * Get VendorOptionId
     *
     * @return int
     */
    public function getVendorOptionId()
    {
        return parent::getData(self::VENDOR_OPTION_ID);
    }

    /**
     * Set GstStatus
     *
     * @param string $gstStatus
     * @return \Loom\VMS\Model\VendorInterface
     */
    public function setGstStatus($gstStatus)
    {
        return $this->setData(self::GST_STATUS, $gstStatus);
    }

    /**
     * Get GstStatus
     *
     * @return string
     */
    public function getGstStatus()
    {
        return parent::getData(self::GST_STATUS);
    }

    /**
     * Set Commission
     *
     * @param float $commission
     * @return \Loom\VMS\Model\VendorInterface
     */
    public function setCommission($commission)
    {
        return $this->setData(self::COMMISSION, $commission);
    }

    /**
     * Get Commission
     *
     * @return float
     */
    public function getCommission()
    {
        return parent::getData(self::COMMISSION);
    }

    /**
     * Set Email
     *
     * @param string $email
     * @return \Loom\VMS\Model\VendorInterface
     */
    public function setEmail($email)
    {
        return $this->setData(self::EMAIL, $email);
    }

    /**
     * Get Email
     *
     * @return string
     */
    public function getEmail()
    {
        return parent::getData(self::EMAIL);
    }

    /**
     * Set PhoneNumber
     *
     * @param string $phoneNumber
     * @return \Loom\VMS\Model\VendorInterface
     */
    public function setPhoneNumber($phoneNumber)
    {
        return $this->setData(self::PHONE_NUMBER, $phoneNumber);
    }

    /**
     * Get PhoneNumber
     *
     * @return string
     */
    public function getPhoneNumber()
    {
        return parent::getData(self::PHONE_NUMBER);
    }

    /**
     * Set AccountName
     *
     * @param string $accountName
     * @return \Loom\VMS\Model\VendorInterface
     */
    public function setAccountName($accountName)
    {
        return $this->setData(self::ACCOUNT_NAME, $accountName);
    }

    /**
     * Get AccountName
     *
     * @return string
     */
    public function getAccountName()
    {
        return parent::getData(self::ACCOUNT_NAME);
    }

    /**
     * Set AccountNumber
     *
     * @param string $accountNumber
     * @return \Loom\VMS\Model\VendorInterface
     */
    public function setAccountNumber($accountNumber)
    {
        return $this->setData(self::ACCOUNT_NUMBER, $accountNumber);
    }

    /**
     * Get AccountNumber
     *
     * @return string
     */
    public function getAccountNumber()
    {
        return parent::getData(self::ACCOUNT_NUMBER);
    }

    /**
     * Set Ifsc
     *
     * @param string $ifsc
     * @return \Loom\VMS\Model\VendorInterface
     */
    public function setIfsc($ifsc)
    {
        return $this->setData(self::IFSC, $ifsc);
    }

    /**
     * Get Ifsc
     *
     * @return string
     */
    public function getIfsc()
    {
        return parent::getData(self::IFSC);
    }

    /**
     * Set FundAccId
     *
     * @param string $fundAccId
     * @return \Loom\VMS\Model\VendorInterface
     */
    public function setFundAccId($fundAccId)
    {
        return $this->setData(self::FUND_ACC_ID, $fundAccId);
    }

    /**
     * Get FundAccId
     *
     * @return string
     */
    public function getFundAccId()
    {
        return parent::getData(self::FUND_ACC_ID);
    }

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Model\VendorInterface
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
     * Set UpdatedAt
     *
     * @param string $updatedAt
     * @return \Loom\VMS\Model\VendorInterface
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

