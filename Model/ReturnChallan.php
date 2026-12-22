<?php

namespace Loom\VMS\Model;

/**
 * ReturnChallan Model Class
 */
class ReturnChallan extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\ReturnChallanInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_returnchallan';

    protected $_cacheTag = 'loom_vms_returnchallan';

    protected $_eventPrefix = 'loom_vms_returnchallan';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\ReturnChallan::class);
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
     * @return \Loom\VMS\Model\ReturnChallanInterface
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
     * @return \Loom\VMS\Model\ReturnChallanInterface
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
     * @return \Loom\VMS\Model\ReturnChallanInterface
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
     * Set RcNumber
     *
     * @param string $rcNumber
     * @return \Loom\VMS\Model\ReturnChallanInterface
     */
    public function setRcNumber($rcNumber)
    {
        return $this->setData(self::RC_NUMBER, $rcNumber);
    }

    /**
     * Get RcNumber
     *
     * @return string
     */
    public function getRcNumber()
    {
        return parent::getData(self::RC_NUMBER);
    }

    /**
     * Set Awb
     *
     * @param string $awb
     * @return \Loom\VMS\Model\ReturnChallanInterface
     */
    public function setAwb($awb)
    {
        return $this->setData(self::AWB, $awb);
    }

    /**
     * Get Awb
     *
     * @return string
     */
    public function getAwb()
    {
        return parent::getData(self::AWB);
    }

    /**
     * Set CourierPartner
     *
     * @param string $courierPartner
     * @return \Loom\VMS\Model\ReturnChallanInterface
     */
    public function setCourierPartner($courierPartner)
    {
        return $this->setData(self::COURIER_PARTNER, $courierPartner);
    }

    /**
     * Get CourierPartner
     *
     * @return string
     */
    public function getCourierPartner()
    {
        return parent::getData(self::COURIER_PARTNER);
    }

    /**
     * Set TotalTaxableAmt
     *
     * @param float $totalTaxableAmt
     * @return \Loom\VMS\Model\ReturnChallanInterface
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
     * @return \Loom\VMS\Model\ReturnChallanInterface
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
     * @return \Loom\VMS\Model\ReturnChallanInterface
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
     * Set ItemCount
     *
     * @param int $itemCount
     * @return \Loom\VMS\Model\ReturnChallanInterface
     */
    public function setItemCount($itemCount)
    {
        return $this->setData(self::ITEM_COUNT, $itemCount);
    }

    /**
     * Get ItemCount
     *
     * @return int
     */
    public function getItemCount()
    {
        return parent::getData(self::ITEM_COUNT);
    }
}

