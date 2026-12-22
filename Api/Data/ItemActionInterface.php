<?php

namespace Loom\VMS\Api\Data;

/**
 * ItemAction Model Interface
 */
interface ItemActionInterface
{
    public const CREATED_AT = 'created_at';

    public const ID = 'id';

    public const ITEM_ID = 'item_id';

    public const ALLOT = 'allot';

    public const ALLOT_TIME = 'allot_time';

    public const URGENT = 'urgent';

    public const URGENT_TIME = 'urgent_time';

    public const REMARKS = 'remarks';

    public const REMARKS_ADDED_BY = 'remarks_added_by';

    public const DEFECTED = 'defected';

    public const DEFECTED_TIME = 'defected_time';

    public const WRONG_PRODUCT = 'wrong_product';

    public const WP_TIME = 'wp_time';

    public const RAC = 'rac';

    public const RAC_TIME = 'rac_time';

    public const CLICK_HISTORY = 'click_history';

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setCreatedAt($createdAt);
    /**
     * Get CreatedAt
     *
     * @return string
     */
    public function getCreatedAt();
    /**
     * Set Id
     *
     * @param int $id
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set ItemId
     *
     * @param int $itemId
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setItemId($itemId);
    /**
     * Get ItemId
     *
     * @return int
     */
    public function getItemId();
    /**
     * Set Allot
     *
     * @param bool $allot
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setAllot($allot);
    /**
     * Get Allot
     *
     * @return bool
     */
    public function getAllot();
    /**
     * Set AllotTime
     *
     * @param string $allotTime
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setAllotTime($allotTime);
    /**
     * Get AllotTime
     *
     * @return string
     */
    public function getAllotTime();
    /**
     * Set Urgent
     *
     * @param bool $urgent
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setUrgent($urgent);
    /**
     * Get Urgent
     *
     * @return bool
     */
    public function getUrgent();
    /**
     * Set UrgentTime
     *
     * @param string $urgentTime
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setUrgentTime($urgentTime);
    /**
     * Get UrgentTime
     *
     * @return string
     */
    public function getUrgentTime();
    /**
     * Set Remarks
     *
     * @param string $remarks
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setRemarks($remarks);
    /**
     * Get Remarks
     *
     * @return string
     */
    public function getRemarks();
    /**
     * Set RemarksAddedBy
     *
     * @param string $remarksAddedBy
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setRemarksAddedBy($remarksAddedBy);
    /**
     * Get RemarksAddedBy
     *
     * @return string
     */
    public function getRemarksAddedBy();
    /**
     * Set Defected
     *
     * @param bool $defected
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setDefected($defected);
    /**
     * Get Defected
     *
     * @return bool
     */
    public function getDefected();
    /**
     * Set DefectedTime
     *
     * @param string $defectedTime
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setDefectedTime($defectedTime);
    /**
     * Get DefectedTime
     *
     * @return string
     */
    public function getDefectedTime();
    /**
     * Set WrongProduct
     *
     * @param bool $wrongProduct
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setWrongProduct($wrongProduct);
    /**
     * Get WrongProduct
     *
     * @return bool
     */
    public function getWrongProduct();
    /**
     * Set WpTime
     *
     * @param string $wpTime
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setWpTime($wpTime);
    /**
     * Get WpTime
     *
     * @return string
     */
    public function getWpTime();
    /**
     * Set Rac
     *
     * @param bool $rac
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setRac($rac);
    /**
     * Get Rac
     *
     * @return bool
     */
    public function getRac();
    /**
     * Set RacTime
     *
     * @param string $racTime
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setRacTime($racTime);
    /**
     * Get RacTime
     *
     * @return string
     */
    public function getRacTime();
    /**
     * Set ClickHistory
     *
     * @param string $clickHistory
     * @return \Loom\VMS\Api\Data\ItemActionInterface
     */
    public function setClickHistory($clickHistory);
    /**
     * Get ClickHistory
     *
     * @return string
     */
    public function getClickHistory();
}

