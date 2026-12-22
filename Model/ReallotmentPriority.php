<?php

namespace Loom\VMS\Model;

/**
 * ReallotmentPriority Model Class
 */
class ReallotmentPriority extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\ReallotmentPriorityInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_reallotmentpriority';

    protected $_cacheTag = 'loom_vms_reallotmentpriority';

    protected $_eventPrefix = 'loom_vms_reallotmentpriority';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\ReallotmentPriority::class);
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
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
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
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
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
     * Set PriorityOne
     *
     * @param string $priorityOne
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
     */
    public function setPriorityOne($priorityOne)
    {
        return $this->setData(self::PRIORITY_ONE, $priorityOne);
    }

    /**
     * Get PriorityOne
     *
     * @return string
     */
    public function getPriorityOne()
    {
        return parent::getData(self::PRIORITY_ONE);
    }

    /**
     * Set PriorityTwo
     *
     * @param string $priorityTwo
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
     */
    public function setPriorityTwo($priorityTwo)
    {
        return $this->setData(self::PRIORITY_TWO, $priorityTwo);
    }

    /**
     * Get PriorityTwo
     *
     * @return string
     */
    public function getPriorityTwo()
    {
        return parent::getData(self::PRIORITY_TWO);
    }

    /**
     * Set PriorityThree
     *
     * @param string $priorityThree
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
     */
    public function setPriorityThree($priorityThree)
    {
        return $this->setData(self::PRIORITY_THREE, $priorityThree);
    }

    /**
     * Get PriorityThree
     *
     * @return string
     */
    public function getPriorityThree()
    {
        return parent::getData(self::PRIORITY_THREE);
    }

    /**
     * Set PriorityFour
     *
     * @param string $priorityFour
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
     */
    public function setPriorityFour($priorityFour)
    {
        return $this->setData(self::PRIORITY_FOUR, $priorityFour);
    }

    /**
     * Get PriorityFour
     *
     * @return string
     */
    public function getPriorityFour()
    {
        return parent::getData(self::PRIORITY_FOUR);
    }

    /**
     * Set PriorityFive
     *
     * @param string $priorityFive
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
     */
    public function setPriorityFive($priorityFive)
    {
        return $this->setData(self::PRIORITY_FIVE, $priorityFive);
    }

    /**
     * Get PriorityFive
     *
     * @return string
     */
    public function getPriorityFive()
    {
        return parent::getData(self::PRIORITY_FIVE);
    }

    /**
     * Set PrioritySix
     *
     * @param string $prioritySix
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
     */
    public function setPrioritySix($prioritySix)
    {
        return $this->setData(self::PRIORITY_SIX, $prioritySix);
    }

    /**
     * Get PrioritySix
     *
     * @return string
     */
    public function getPrioritySix()
    {
        return parent::getData(self::PRIORITY_SIX);
    }

    /**
     * Set PrioritySeven
     *
     * @param string $prioritySeven
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
     */
    public function setPrioritySeven($prioritySeven)
    {
        return $this->setData(self::PRIORITY_SEVEN, $prioritySeven);
    }

    /**
     * Get PrioritySeven
     *
     * @return string
     */
    public function getPrioritySeven()
    {
        return parent::getData(self::PRIORITY_SEVEN);
    }

    /**
     * Set PriorityEight
     *
     * @param string $priorityEight
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
     */
    public function setPriorityEight($priorityEight)
    {
        return $this->setData(self::PRIORITY_EIGHT, $priorityEight);
    }

    /**
     * Get PriorityEight
     *
     * @return string
     */
    public function getPriorityEight()
    {
        return parent::getData(self::PRIORITY_EIGHT);
    }

    /**
     * Set PriorityNine
     *
     * @param string $priorityNine
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
     */
    public function setPriorityNine($priorityNine)
    {
        return $this->setData(self::PRIORITY_NINE, $priorityNine);
    }

    /**
     * Get PriorityNine
     *
     * @return string
     */
    public function getPriorityNine()
    {
        return parent::getData(self::PRIORITY_NINE);
    }

    /**
     * Set PriorityTen
     *
     * @param string $priorityTen
     * @return \Loom\VMS\Model\ReallotmentPriorityInterface
     */
    public function setPriorityTen($priorityTen)
    {
        return $this->setData(self::PRIORITY_TEN, $priorityTen);
    }

    /**
     * Get PriorityTen
     *
     * @return string
     */
    public function getPriorityTen()
    {
        return parent::getData(self::PRIORITY_TEN);
    }
}

