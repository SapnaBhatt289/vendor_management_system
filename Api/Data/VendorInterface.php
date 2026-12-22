<?php

namespace Loom\VMS\Api\Data;

/**
 * Vendor Model Interface
 */
interface VendorInterface
{
    public const ID = 'id';

    public const VENDOR_NAME = 'vendor_name';

    public const VENDOR_OPTION_ID = 'vendor_option_id';

    public const GST_STATUS = 'gst_status';

    public const COMMISSION = 'commission';

    public const EMAIL = 'email';

    public const PHONE_NUMBER = 'phone_number';

    public const ACCOUNT_NAME = 'account_name';

    public const ACCOUNT_NUMBER = 'account_number';

    public const IFSC = 'ifsc';

    public const FUND_ACC_ID = 'fund_acc_id';

    public const CREATED_AT = 'created_at';

    public const UPDATED_AT = 'updated_at';

    /**
     * Set Id
     *
     * @param int $id
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set VendorName
     *
     * @param string $vendorName
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setVendorName($vendorName);
    /**
     * Get VendorName
     *
     * @return string
     */
    public function getVendorName();
    /**
     * Set VendorOptionId
     *
     * @param int $vendorOptionId
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setVendorOptionId($vendorOptionId);
    /**
     * Get VendorOptionId
     *
     * @return int
     */
    public function getVendorOptionId();
    /**
     * Set GstStatus
     *
     * @param string $gstStatus
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setGstStatus($gstStatus);
    /**
     * Get GstStatus
     *
     * @return string
     */
    public function getGstStatus();
    /**
     * Set Commission
     *
     * @param float $commission
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setCommission($commission);
    /**
     * Get Commission
     *
     * @return float
     */
    public function getCommission();
    /**
     * Set Email
     *
     * @param string $email
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setEmail($email);
    /**
     * Get Email
     *
     * @return string
     */
    public function getEmail();
    /**
     * Set PhoneNumber
     *
     * @param string $phoneNumber
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setPhoneNumber($phoneNumber);
    /**
     * Get PhoneNumber
     *
     * @return string
     */
    public function getPhoneNumber();
    /**
     * Set AccountName
     *
     * @param string $accountName
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setAccountName($accountName);
    /**
     * Get AccountName
     *
     * @return string
     */
    public function getAccountName();
    /**
     * Set AccountNumber
     *
     * @param string $accountNumber
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setAccountNumber($accountNumber);
    /**
     * Get AccountNumber
     *
     * @return string
     */
    public function getAccountNumber();
    /**
     * Set Ifsc
     *
     * @param string $ifsc
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setIfsc($ifsc);
    /**
     * Get Ifsc
     *
     * @return string
     */
    public function getIfsc();
    /**
     * Set FundAccId
     *
     * @param string $fundAccId
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setFundAccId($fundAccId);
    /**
     * Get FundAccId
     *
     * @return string
     */
    public function getFundAccId();
    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\VendorInterface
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
     * @return \Loom\VMS\Api\Data\VendorInterface
     */
    public function setUpdatedAt($updatedAt);
    /**
     * Get UpdatedAt
     *
     * @return string
     */
    public function getUpdatedAt();
}

