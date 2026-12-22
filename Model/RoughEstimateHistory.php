<?php

namespace Loom\VMS\Model;

/**
 * RoughEstimateHistory Model Class
 */
class RoughEstimateHistory extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\RoughEstimateHistoryInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_roughestimatehistory';

    protected $_cacheTag = 'loom_vms_roughestimatehistory';

    protected $_eventPrefix = 'loom_vms_roughestimatehistory';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\RoughEstimateHistory::class);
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
     * @return \Loom\VMS\Model\RoughEstimateHistoryInterface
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
     * @return \Loom\VMS\Model\RoughEstimateHistoryInterface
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
     * @return \Loom\VMS\Model\RoughEstimateHistoryInterface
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
     * Set ReNumber
     *
     * @param string $reNumber
     * @return \Loom\VMS\Model\RoughEstimateHistoryInterface
     */
    public function setReNumber($reNumber)
    {
        return $this->setData(self::RE_NUMBER, $reNumber);
    }

    /**
     * Get ReNumber
     *
     * @return string
     */
    public function getReNumber()
    {
        return parent::getData(self::RE_NUMBER);
    }

    /**
     * Set ItemId
     *
     * @param string $itemId
     * @return \Loom\VMS\Model\RoughEstimateHistoryInterface
     */
    public function setItemId($itemId)
    {
        return $this->setData(self::ITEM_ID, $itemId);
    }

    /**
     * Get ItemId
     *
     * @return string
     */
    public function getItemId()
    {
        return parent::getData(self::ITEM_ID);
    }
}

