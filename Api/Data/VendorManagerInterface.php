<?php

namespace Loom\VMS\Api\Data;

/**
 * VendorManager Model Interface
 */
interface VendorManagerInterface
{
    public const ID = 'id';

    public const USER_NAME = 'user_name';

    public const USER_EMAIL = 'user_email';

    public const PHONE_NUMBER = 'phone_number';

    public const CREATED_AT = 'created_at';

    public const UPDATED_AT = 'updated_at';

    /**
     * Set Id
     *
     * @param int $id
     * @return \Loom\VMS\Api\Data\VendorManagerInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set UserName
     *
     * @param string $userName
     * @return \Loom\VMS\Api\Data\VendorManagerInterface
     */
    public function setUserName($userName);
    /**
     * Get UserName
     *
     * @return string
     */
    public function getUserName();
    /**
     * Set UserEmail
     *
     * @param string $userEmail
     * @return \Loom\VMS\Api\Data\VendorManagerInterface
     */
    public function setUserEmail($userEmail);
    /**
     * Get UserEmail
     *
     * @return string
     */
    public function getUserEmail();
    /**
     * Set PhoneNumber
     *
     * @param string $phoneNumber
     * @return \Loom\VMS\Api\Data\VendorManagerInterface
     */
    public function setPhoneNumber($phoneNumber);
    /**
     * Get PhoneNumber
     *
     * @return string
     */
    public function getPhoneNumber();
    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\VendorManagerInterface
     */
    public function setCreatedAt($createdAt);
    /**
     * Get CreatedAt
     *
     * @return string
     */
    public function getCreatedAt();
    /**
     * Set UpdatedAt
     *
     * @param string $updatedAt
     * @return \Loom\VMS\Api\Data\VendorManagerInterface
     */
    public function setUpdatedAt($updatedAt);
    /**
     * Get UpdatedAt
     *
     * @return string
     */
    public function getUpdatedAt();
}

