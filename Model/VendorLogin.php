<?php

namespace Loom\VMS\Model;

/**
 * VendorLogin Model Class
 */
class VendorLogin extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\VendorLoginInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_vendorlogin';

    protected $_cacheTag = 'loom_vms_vendorlogin';

    protected $_eventPrefix = 'loom_vms_vendorlogin';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\VendorLogin::class);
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
     * @return \Loom\VMS\Model\VendorLoginInterface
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
     * @return \Loom\VMS\Model\VendorLoginInterface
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
     * @return \Loom\VMS\Model\VendorLoginInterface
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
     * Set PhoneNumber
     *
     * @param string $phoneNumber
     * @return \Loom\VMS\Model\VendorLoginInterface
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
     * Set CanEdit
     *
     * @param bool $canEdit
     * @return \Loom\VMS\Model\VendorLoginInterface
     */
    public function setCanEdit($canEdit)
    {
        return $this->setData(self::CAN_EDIT, $canEdit);
    }

    /**
     * Get CanEdit
     *
     * @return bool
     */
    public function getCanEdit()
    {
        return parent::getData(self::CAN_EDIT);
    }

    /**
     * Set UpdatedAt
     *
     * @param string $updatedAt
     * @return \Loom\VMS\Model\VendorLoginInterface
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

