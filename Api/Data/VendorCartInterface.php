<?php

namespace Loom\VMS\Api\Data;

/**
 * VendorCart Model Interface
 */
interface VendorCartInterface
{
    public const CREATED_AT = 'created_at';

    public const ID = 'id';

    public const PARENT_ID = 'parent_id';

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\VendorCartInterface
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
     * @return \Loom\VMS\Api\Data\VendorCartInterface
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
     * @return \Loom\VMS\Api\Data\VendorCartInterface
     */
    public function setParentId($parentId);
    /**
     * Get ParentId
     *
     * @return int
     */
    public function getParentId();
}

