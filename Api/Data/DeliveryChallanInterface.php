<?php

namespace Loom\VMS\Api\Data;

/**
 * DeliveryChallan Model Interface
 */
interface DeliveryChallanInterface
{
    public const CREATED_AT = 'created_at';

    public const ID = 'id';

    public const VENDOR_ID = 'vendor_id';

    public const DC_NUMBER = 'dc_number';

    public const TOTAL_TAXABLE_AMT = 'total_taxable_amt';

    public const TOTAL_GST_AMT = 'total_gst_amt';

    public const TOTAL_INVOICE_AMT = 'total_invoice_amt';

    public const INVOICE_IMAGE = 'invoice_image';

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\DeliveryChallanInterface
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
     * @return \Loom\VMS\Api\Data\DeliveryChallanInterface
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
     * @return \Loom\VMS\Api\Data\DeliveryChallanInterface
     */
    public function setVendorId($vendorId);
    /**
     * Get VendorId
     *
     * @return int
     */
    public function getVendorId();
    /**
     * Set DcNumber
     *
     * @param string $dcNumber
     * @return \Loom\VMS\Api\Data\DeliveryChallanInterface
     */
    public function setDcNumber($dcNumber);
    /**
     * Get DcNumber
     *
     * @return string
     */
    public function getDcNumber();
    /**
     * Set TotalTaxableAmt
     *
     * @param float $totalTaxableAmt
     * @return \Loom\VMS\Api\Data\DeliveryChallanInterface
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
     * @return \Loom\VMS\Api\Data\DeliveryChallanInterface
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
     * @return \Loom\VMS\Api\Data\DeliveryChallanInterface
     */
    public function setTotalInvoiceAmt($totalInvoiceAmt);
    /**
     * Get TotalInvoiceAmt
     *
     * @return float
     */
    public function getTotalInvoiceAmt();
    /**
     * Set InvoiceImage
     *
     * @param string $invoiceImage
     * @return \Loom\VMS\Api\Data\DeliveryChallanInterface
     */
    public function setInvoiceImage($invoiceImage);
    /**
     * Get InvoiceImage
     *
     * @return string
     */
    public function getInvoiceImage();
}

