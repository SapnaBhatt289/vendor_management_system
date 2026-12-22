<?php

namespace Loom\VMS\Model;

use Magento\Framework\Session\SessionManager;

class Session extends SessionManager
{
    const VENDOR_ID = 'vendor_id';
    const USER_ID = 'user_id';
    const ADMIN_ID = 'admin_id';
    const ADMIN_NAME = 'admin_name';
    const READ_ONLY_USER = 'read_only_user';

    /**
     * Set vendor id function
     *
     * @param int $vendorId
     * @return void
     */
    public function setVendorId($vendorId)
    {
        $this->setData(self::VENDOR_ID, $vendorId);
    }

    /**
     * Get vendor Id function
     *
     * @return void
     */
    public function getVendorId()
    {
        return $this->getData(self::VENDOR_ID);
    }

    /**
     * Is user logged in function
     *
     * @return boolean
     */
    public function isLoggedIn()
    {
        return (bool)$this->getUserId();
    }

    /**
     * Logout the user function
     *
     * @return void
     */
    public function logout($destroy = false)
    {
        // $this->unsetData(self::USER_ID);
        // if($distroy){
        //     $this->destroy([]);
        // }
        $this->unsetData(self::USER_ID);
        $this->unsetData(self::VENDOR_ID);
        if ($destroy) {
            $this->clearStorage(); // DO NOT call destroy
        }
    }

    /**
     * Set user id function
     *
     * @param int $userId
     * @return void
     */
    public function setUserId($userId)
    {
        $this->setData(self::USER_ID, $userId);
    }

    /**
     * Get user Id function
     *
     * @return void
     */
    public function getUserId()
    {
        return $this->getData(self::USER_ID);
    }

     /**
     * Set adminId function
     *
     * @param int $adminId
     * @return void
     */
    public function setAdminId($adminId)
    {
        $this->setData(self::ADMIN_ID, $adminId);
    }

    /**
     * Get admin Id function
     *
     * @return int
     */
    public function getAdminId()
    {
        return $this->getData(self::ADMIN_ID);
    }

    /**
     * Set adminId function
     *
     * @param string $adminName
     * @return void
     */
    public function setAdmiName($adminName)
    {
        $this->setData(self::ADMIN_NAME, $adminName);
    }

    /**
     * Get adminName function
     *
     * @return string
     */
    public function getAdmiName()
    {
        return $this->getData(self::ADMIN_NAME);
    }

     /**
     * Is user logged in function
     *
     * @return boolean
     */
    public function isAdminLoggedIn()
    {
        return (bool)$this->getAdminId();
    }

    /**
     * Logout the user function
     *
     * @return void
     */
    public function logoutAdmin($destroy = false)
    {
        // $this->unsetData(self::ADMIN_ID);
        // if($distroy){
        //     $this->destroy([]);
        // }
        $this->unsetData(self::ADMIN_ID);
        $this->unsetData(self::ADMIN_NAME);
        if ($destroy) {
            $this->clearStorage(); // DO NOT call destroy
        }
    }

    /**
     * Is user read only function function
     *
     * @param bool $flag
     * @return void
     */
    public function setUserPermission($flag)
    {
        $this->setData(self::READ_ONLY_USER, $flag);
    }

    /**
     * Is user pemission function
     *
     * @return string
     */
    public function getUserPermission()
    {
        return $this->getData(self::READ_ONLY_USER);
    }
}
