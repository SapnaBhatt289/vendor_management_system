<?php

namespace Loom\VMS\Model;

/**
 * RoughtEstimate Model Class
 */
class RoughtEstimate extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\RoughtEstimateInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_roughtestimate';

    protected $_cacheTag = 'loom_vms_roughtestimate';

    protected $_eventPrefix = 'loom_vms_roughtestimate';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\RoughtEstimate::class);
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
     * @return \Loom\VMS\Model\RoughtEstimateInterface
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
     * @return \Loom\VMS\Model\RoughtEstimateInterface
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
     * @return \Loom\VMS\Model\RoughtEstimateInterface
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
     * Set Status
     *
     * @param bool $status
     * @return \Loom\VMS\Model\RoughtEstimateInterface
     */
    public function setStatus($status)
    {
        return $this->setData(self::STATUS, $status);
    }

    /**
     * Get Status
     *
     * @return bool
     */
    public function getStatus()
    {
        return parent::getData(self::STATUS);
    }
}

