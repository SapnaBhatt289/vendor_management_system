<?php

namespace Loom\VMS\Model;

/**
 * VendorCommission Model Class
 */
class VendorCommission extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\VendorCommissionInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_vendorcommission';

    protected $_cacheTag = 'loom_vms_vendorcommission';

    protected $_eventPrefix = 'loom_vms_vendorcommission';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\VendorCommission::class);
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
     * @return \Loom\VMS\Model\VendorCommissionInterface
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
     * @return \Loom\VMS\Model\VendorCommissionInterface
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
     * Set ParentId
     *
     * @param int $parentId
     * @return \Loom\VMS\Model\VendorCommissionInterface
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
     * Set FromDate
     *
     * @param string $fromDate
     * @return \Loom\VMS\Model\VendorCommissionInterface
     */
    public function setFromDate($fromDate)
    {
        return $this->setData(self::FROM_DATE, $fromDate);
    }

    /**
     * Get FromDate
     *
     * @return string
     */
    public function getFromDate()
    {
        return parent::getData(self::FROM_DATE);
    }

    /**
     * Set ToDate
     *
     * @param string $toDate
     * @return \Loom\VMS\Model\VendorCommissionInterface
     */
    public function setToDate($toDate)
    {
        return $this->setData(self::TO_DATE, $toDate);
    }

    /**
     * Get ToDate
     *
     * @return string
     */
    public function getToDate()
    {
        return parent::getData(self::TO_DATE);
    }

    /**
     * Set Commission
     *
     * @param float $commission
     * @return \Loom\VMS\Model\VendorCommissionInterface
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
     * Set UpdatedAt
     *
     * @param string $updatedAt
     * @return \Loom\VMS\Model\VendorCommissionInterface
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

