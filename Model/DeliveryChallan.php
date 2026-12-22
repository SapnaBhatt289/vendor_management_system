<?php

namespace Loom\VMS\Model;

/**
 * DeliveryChallan Model Class
 */
class DeliveryChallan extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\DeliveryChallanInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_deliverychallan';

    protected $_cacheTag = 'loom_vms_deliverychallan';

    protected $_eventPrefix = 'loom_vms_deliverychallan';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\DeliveryChallan::class);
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
     * @return \Loom\VMS\Model\DeliveryChallanInterface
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
     * @return \Loom\VMS\Model\DeliveryChallanInterface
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
     * Set VendorId
     *
     * @param int $vendorId
     * @return \Loom\VMS\Model\DeliveryChallanInterface
     */
    public function setVendorId($vendorId)
    {
        return $this->setData(self::VENDOR_ID, $vendorId);
    }

    /**
     * Get VendorId
     *
     * @return int
     */
    public function getVendorId()
    {
        return parent::getData(self::VENDOR_ID);
    }

    /**
     * Set DcNumber
     *
     * @param string $dcNumber
     * @return \Loom\VMS\Model\DeliveryChallanInterface
     */
    public function setDcNumber($dcNumber)
    {
        return $this->setData(self::DC_NUMBER, $dcNumber);
    }

    /**
     * Get DcNumber
     *
     * @return string
     */
    public function getDcNumber()
    {
        return parent::getData(self::DC_NUMBER);
    }

    /**
     * Set TotalTaxableAmt
     *
     * @param float $totalTaxableAmt
     * @return \Loom\VMS\Model\DeliveryChallanInterface
     */
    public function setTotalTaxableAmt($totalTaxableAmt)
    {
        return $this->setData(self::TOTAL_TAXABLE_AMT, $totalTaxableAmt);
    }

    /**
     * Get TotalTaxableAmt
     *
     * @return float
     */
    public function getTotalTaxableAmt()
    {
        return parent::getData(self::TOTAL_TAXABLE_AMT);
    }

    /**
     * Set TotalGstAmt
     *
     * @param float $totalGstAmt
     * @return \Loom\VMS\Model\DeliveryChallanInterface
     */
    public function setTotalGstAmt($totalGstAmt)
    {
        return $this->setData(self::TOTAL_GST_AMT, $totalGstAmt);
    }

    /**
     * Get TotalGstAmt
     *
     * @return float
     */
    public function getTotalGstAmt()
    {
        return parent::getData(self::TOTAL_GST_AMT);
    }

    /**
     * Set TotalInvoiceAmt
     *
     * @param float $totalInvoiceAmt
     * @return \Loom\VMS\Model\DeliveryChallanInterface
     */
    public function setTotalInvoiceAmt($totalInvoiceAmt)
    {
        return $this->setData(self::TOTAL_INVOICE_AMT, $totalInvoiceAmt);
    }

    /**
     * Get TotalInvoiceAmt
     *
     * @return float
     */
    public function getTotalInvoiceAmt()
    {
        return parent::getData(self::TOTAL_INVOICE_AMT);
    }

    /**
     * Set InvoiceImage
     *
     * @param string $invoiceImage
     * @return \Loom\VMS\Model\DeliveryChallanInterface
     */
    public function setInvoiceImage($invoiceImage)
    {
        return $this->setData(self::INVOICE_IMAGE, $invoiceImage);
    }

    /**
     * Get InvoiceImage
     *
     * @return string
     */
    public function getInvoiceImage()
    {
        return parent::getData(self::INVOICE_IMAGE);
    }
}

