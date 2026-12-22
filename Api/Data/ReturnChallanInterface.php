<?php

namespace Loom\VMS\Api\Data;

/**
 * ReturnChallan Model Interface
 */
interface ReturnChallanInterface
{
    public const CREATED_AT = 'created_at';

    public const ID = 'id';

    public const VENDOR_ID = 'vendor_id';

    public const RC_NUMBER = 'rc_number';

    public const AWB = 'awb';

    public const COURIER_PARTNER = 'courier_partner';

    public const TOTAL_TAXABLE_AMT = 'total_taxable_amt';

    public const TOTAL_GST_AMT = 'total_gst_amt';

    public const TOTAL_INVOICE_AMT = 'total_invoice_amt';

    public const ITEM_COUNT = 'item_count';

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\ReturnChallanInterface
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
     * @return \Loom\VMS\Api\Data\ReturnChallanInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set VendorId
     *
     * @param int $vendorId
     * @return \Loom\VMS\Api\Data\ReturnChallanInterface
     */
    public function setVendorId($vendorId);
    /**
     * Get VendorId
     *
     * @return int
     */
    public function getVendorId();
    /**
     * Set RcNumber
     *
     * @param string $rcNumber
     * @return \Loom\VMS\Api\Data\ReturnChallanInterface
     */
    public function setRcNumber($rcNumber);
    /**
     * Get RcNumber
     *
     * @return string
     */
    public function getRcNumber();
    /**
     * Set Awb
     *
     * @param string $awb
     * @return \Loom\VMS\Api\Data\ReturnChallanInterface
     */
    public function setAwb($awb);
    /**
     * Get Awb
     *
     * @return string
     */
    public function getAwb();
    /**
     * Set CourierPartner
     *
     * @param string $courierPartner
     * @return \Loom\VMS\Api\Data\ReturnChallanInterface
     */
    public function setCourierPartner($courierPartner);
    /**
     * Get CourierPartner
     *
     * @return string
     */
    public function getCourierPartner();
    /**
     * Set TotalTaxableAmt
     *
     * @param float $totalTaxableAmt
     * @return \Loom\VMS\Api\Data\ReturnChallanInterface
     */
    public function setTotalTaxableAmt($totalTaxableAmt);
    /**
     * Get TotalTaxableAmt
     *
     * @return float
     */
    public function getTotalTaxableAmt();
    /**
     * Set TotalGstAmt
     *
     * @param float $totalGstAmt
     * @return \Loom\VMS\Api\Data\ReturnChallanInterface
     */
    public function setTotalGstAmt($totalGstAmt);
    /**
     * Get TotalGstAmt
     *
     * @return float
     */
    public function getTotalGstAmt();
    /**
     * Set TotalInvoiceAmt
     *
     * @param float $totalInvoiceAmt
     * @return \Loom\VMS\Api\Data\ReturnChallanInterface
     */
    public function setTotalInvoiceAmt($totalInvoiceAmt);
    /**
     * Get TotalInvoiceAmt
     *
     * @return float
     */
    public function getTotalInvoiceAmt();
    /**
     * Set ItemCount
     *
     * @param int $itemCount
     * @return \Loom\VMS\Api\Data\ReturnChallanInterface
     */
    public function setItemCount($itemCount);
    /**
     * Get ItemCount
     *
     * @return int
     */
    public function getItemCount();
}

