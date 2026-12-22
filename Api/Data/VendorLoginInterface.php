<?php

namespace Loom\VMS\Api\Data;

/**
 * VendorLogin Model Interface
 */
interface VendorLoginInterface
{
    public const CREATED_AT = 'created_at';

    public const ID = 'id';

    public const PARENT_ID = 'parent_id';

    public const PHONE_NUMBER = 'phone_number';

    public const CAN_EDIT = 'can_edit';

    public const UPDATED_AT = 'updated_at';

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\VendorLoginInterface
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
     * @return \Loom\VMS\Api\Data\VendorLoginInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set ParentId
     *
     * @param int $parentId
     * @return \Loom\VMS\Api\Data\VendorLoginInterface
     */
    public function setParentId($parentId);
    /**
     * Get ParentId
     *
     * @return int
     */
    public function getParentId();
    /**
     * Set PhoneNumber
     *
     * @param string $phoneNumber
     * @return \Loom\VMS\Api\Data\VendorLoginInterface
     */
    public function setPhoneNumber($phoneNumber);
    /**
     * Get PhoneNumber
     *
     * @return string
     */
    public function getPhoneNumber();
    /**
     * Set CanEdit
     *
     * @param bool $canEdit
     * @return \Loom\VMS\Api\Data\VendorLoginInterface
     */
    public function setCanEdit($canEdit);
    /**
     * Get CanEdit
     *
     * @return bool
     */
    public function getCanEdit();
    /**
     * Set UpdatedAt
     *
     * @param string $updatedAt
     * @return \Loom\VMS\Api\Data\VendorLoginInterface
     */
    public function setUpdatedAt($updatedAt);
    /**
     * Get UpdatedAt
     *
     * @return string
     */
    public function getUpdatedAt();
}

