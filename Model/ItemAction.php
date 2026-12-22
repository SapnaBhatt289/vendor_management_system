<?php

namespace Loom\VMS\Model;

/**
 * ItemAction Model Class
 */
class ItemAction extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\ItemActionInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_itemaction';

    protected $_cacheTag = 'loom_vms_itemaction';

    protected $_eventPrefix = 'loom_vms_itemaction';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\ItemAction::class);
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
     * @return \Loom\VMS\Model\ItemActionInterface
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
     * @return \Loom\VMS\Model\ItemActionInterface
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
     * Set ItemId
     *
     * @param int $itemId
     * @return \Loom\VMS\Model\ItemActionInterface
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
     * Set Allot
     *
     * @param bool $allot
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setAllot($allot)
    {
        return $this->setData(self::ALLOT, $allot);
    }

    /**
     * Get Allot
     *
     * @return bool
     */
    public function getAllot()
    {
        return parent::getData(self::ALLOT);
    }

    /**
     * Set AllotTime
     *
     * @param string $allotTime
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setAllotTime($allotTime)
    {
        return $this->setData(self::ALLOT_TIME, $allotTime);
    }

    /**
     * Get AllotTime
     *
     * @return string
     */
    public function getAllotTime()
    {
        return parent::getData(self::ALLOT_TIME);
    }

    /**
     * Set Urgent
     *
     * @param bool $urgent
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setUrgent($urgent)
    {
        return $this->setData(self::URGENT, $urgent);
    }

    /**
     * Get Urgent
     *
     * @return bool
     */
    public function getUrgent()
    {
        return parent::getData(self::URGENT);
    }

    /**
     * Set UrgentTime
     *
     * @param string $urgentTime
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setUrgentTime($urgentTime)
    {
        return $this->setData(self::URGENT_TIME, $urgentTime);
    }

    /**
     * Get UrgentTime
     *
     * @return string
     */
    public function getUrgentTime()
    {
        return parent::getData(self::URGENT_TIME);
    }

    /**
     * Set Remarks
     *
     * @param string $remarks
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setRemarks($remarks)
    {
        return $this->setData(self::REMARKS, $remarks);
    }

    /**
     * Get Remarks
     *
     * @return string
     */
    public function getRemarks()
    {
        return parent::getData(self::REMARKS);
    }

    /**
     * Set RemarksAddedBy
     *
     * @param string $remarksAddedBy
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setRemarksAddedBy($remarksAddedBy)
    {
        return $this->setData(self::REMARKS_ADDED_BY, $remarksAddedBy);
    }

    /**
     * Get RemarksAddedBy
     *
     * @return string
     */
    public function getRemarksAddedBy()
    {
        return parent::getData(self::REMARKS_ADDED_BY);
    }

    /**
     * Set Defected
     *
     * @param bool $defected
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setDefected($defected)
    {
        return $this->setData(self::DEFECTED, $defected);
    }

    /**
     * Get Defected
     *
     * @return bool
     */
    public function getDefected()
    {
        return parent::getData(self::DEFECTED);
    }

    /**
     * Set DefectedTime
     *
     * @param string $defectedTime
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setDefectedTime($defectedTime)
    {
        return $this->setData(self::DEFECTED_TIME, $defectedTime);
    }

    /**
     * Get DefectedTime
     *
     * @return string
     */
    public function getDefectedTime()
    {
        return parent::getData(self::DEFECTED_TIME);
    }

    /**
     * Set WrongProduct
     *
     * @param bool $wrongProduct
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setWrongProduct($wrongProduct)
    {
        return $this->setData(self::WRONG_PRODUCT, $wrongProduct);
    }

    /**
     * Get WrongProduct
     *
     * @return bool
     */
    public function getWrongProduct()
    {
        return parent::getData(self::WRONG_PRODUCT);
    }

    /**
     * Set WpTime
     *
     * @param string $wpTime
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setWpTime($wpTime)
    {
        return $this->setData(self::WP_TIME, $wpTime);
    }

    /**
     * Get WpTime
     *
     * @return string
     */
    public function getWpTime()
    {
        return parent::getData(self::WP_TIME);
    }

    /**
     * Set Rac
     *
     * @param bool $rac
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setRac($rac)
    {
        return $this->setData(self::RAC, $rac);
    }

    /**
     * Get Rac
     *
     * @return bool
     */
    public function getRac()
    {
        return parent::getData(self::RAC);
    }

    /**
     * Set RacTime
     *
     * @param string $racTime
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setRacTime($racTime)
    {
        return $this->setData(self::RAC_TIME, $racTime);
    }

    /**
     * Get RacTime
     *
     * @return string
     */
    public function getRacTime()
    {
        return parent::getData(self::RAC_TIME);
    }

    /**
     * Set ClickHistory
     *
     * @param string $clickHistory
     * @return \Loom\VMS\Model\ItemActionInterface
     */
    public function setClickHistory($clickHistory)
    {
        return $this->setData(self::CLICK_HISTORY, $clickHistory);
    }

    /**
     * Get ClickHistory
     *
     * @return string
     */
    public function getClickHistory()
    {
        return parent::getData(self::CLICK_HISTORY);
    }
}

