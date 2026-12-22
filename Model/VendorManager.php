<?php

namespace Loom\VMS\Model;

/**
 * VendorManager Model Class
 */
class VendorManager extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\VendorManagerInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_vendormanager';

    protected $_cacheTag = 'loom_vms_vendormanager';

    protected $_eventPrefix = 'loom_vms_vendormanager';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\VendorManager::class);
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
     * @return \Loom\VMS\Model\VendorManagerInterface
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
     * Set UserName
     *
     * @param string $userName
     * @return \Loom\VMS\Model\VendorManagerInterface
     */
    public function setUserName($userName)
    {
        return $this->setData(self::USER_NAME, $userName);
    }

    /**
     * Get UserName
     *
     * @return string
     */
    public function getUserName()
    {
        return parent::getData(self::USER_NAME);
    }

    /**
     * Set UserEmail
     *
     * @param string $userEmail
     * @return \Loom\VMS\Model\VendorManagerInterface
     */
    public function setUserEmail($userEmail)
    {
        return $this->setData(self::USER_EMAIL, $userEmail);
    }

    /**
     * Get UserEmail
     *
     * @return string
     */
    public function getUserEmail()
    {
        return parent::getData(self::USER_EMAIL);
    }

    /**
     * Set PhoneNumber
     *
     * @param string $phoneNumber
     * @return \Loom\VMS\Model\VendorManagerInterface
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
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Model\VendorManagerInterface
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
     * @return \Loom\VMS\Model\VendorManagerInterface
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

