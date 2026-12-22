<?php

namespace Loom\VMS\Model;

/**
 * RoughEstimateItem Model Class
 */
class RoughEstimateItem extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface, \Loom\VMS\Api\Data\RoughEstimateItemInterface
{
    final public const NOROUTE_ENTITY_ID = 'no-route';

    final public const CACHE_TAG = 'loom_vms_roughestimateitem';

    protected $_cacheTag = 'loom_vms_roughestimateitem';

    protected $_eventPrefix = 'loom_vms_roughestimateitem';

    /**
     * Set resource model
     */
    public function _construct()
    {
        $this->_init(\Loom\VMS\Model\ResourceModel\RoughEstimateItem::class);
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
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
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
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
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
     * Set ReId
     *
     * @param int $reId
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setReId($reId)
    {
        return $this->setData(self::RE_ID, $reId);
    }

    /**
     * Get ReId
     *
     * @return int
     */
    public function getReId()
    {
        return parent::getData(self::RE_ID);
    }

    /**
     * Set ItemId
     *
     * @param int $itemId
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setItemId($itemId)
    {
        return $this->setData(self::ITEM_ID, $itemId);
    }

    /**
     * Get ItemId
     *
     * @return int
     */
    public function getItemId()
    {
        return parent::getData(self::ITEM_ID);
    }

    /**
     * Set ItemName
     *
     * @param string $itemName
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setItemName($itemName)
    {
        return $this->setData(self::ITEM_NAME, $itemName);
    }

    /**
     * Get ItemName
     *
     * @return string
     */
    public function getItemName()
    {
        return parent::getData(self::ITEM_NAME);
    }

    /**
     * Set Sku
     *
     * @param string $sku
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setSku($sku)
    {
        return $this->setData(self::SKU, $sku);
    }

    /**
     * Get Sku
     *
     * @return string
     */
    public function getSku()
    {
        return parent::getData(self::SKU);
    }

    /**
     * Set Size
     *
     * @param string $size
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setSize($size)
    {
        return $this->setData(self::SIZE, $size);
    }

    /**
     * Get Size
     *
     * @return string
     */
    public function getSize()
    {
        return parent::getData(self::SIZE);
    }

    /**
     * Set HsnCode
     *
     * @param string $hsnCode
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setHsnCode($hsnCode)
    {
        return $this->setData(self::HSN_CODE, $hsnCode);
    }

    /**
     * Get HsnCode
     *
     * @return string
     */
    public function getHsnCode()
    {
        return parent::getData(self::HSN_CODE);
    }

    /**
     * Set QtyOrdered
     *
     * @param float $qtyOrdered
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setQtyOrdered($qtyOrdered)
    {
        return $this->setData(self::QTY_ORDERED, $qtyOrdered);
    }

    /**
     * Get QtyOrdered
     *
     * @return float
     */
    public function getQtyOrdered()
    {
        return parent::getData(self::QTY_ORDERED);
    }

    /**
     * Set CostToLoom
     *
     * @param float $costToLoom
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setCostToLoom($costToLoom)
    {
        return $this->setData(self::COST_TO_LOOM, $costToLoom);
    }

    /**
     * Get CostToLoom
     *
     * @return float
     */
    public function getCostToLoom()
    {
        return parent::getData(self::COST_TO_LOOM);
    }

    /**
     * Set TaxableAmt
     *
     * @param float $taxableAmt
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setTaxableAmt($taxableAmt)
    {
        return $this->setData(self::TAXABLE_AMT, $taxableAmt);
    }

    /**
     * Get TaxableAmt
     *
     * @return float
     */
    public function getTaxableAmt()
    {
        return parent::getData(self::TAXABLE_AMT);
    }

    /**
     * Set CgstRate
     *
     * @param float $cgstRate
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setCgstRate($cgstRate)
    {
        return $this->setData(self::CGST_RATE, $cgstRate);
    }

    /**
     * Get CgstRate
     *
     * @return float
     */
    public function getCgstRate()
    {
        return parent::getData(self::CGST_RATE);
    }

    /**
     * Set CgstAmt
     *
     * @param float $cgstAmt
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setCgstAmt($cgstAmt)
    {
        return $this->setData(self::CGST_AMT, $cgstAmt);
    }

    /**
     * Get CgstAmt
     *
     * @return float
     */
    public function getCgstAmt()
    {
        return parent::getData(self::CGST_AMT);
    }

    /**
     * Set SgstRate
     *
     * @param float $sgstRate
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setSgstRate($sgstRate)
    {
        return $this->setData(self::SGST_RATE, $sgstRate);
    }

    /**
     * Get SgstRate
     *
     * @return float
     */
    public function getSgstRate()
    {
        return parent::getData(self::SGST_RATE);
    }

    /**
     * Set SgstAmt
     *
     * @param float $sgstAmt
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setSgstAmt($sgstAmt)
    {
        return $this->setData(self::SGST_AMT, $sgstAmt);
    }

    /**
     * Get SgstAmt
     *
     * @return float
     */
    public function getSgstAmt()
    {
        return parent::getData(self::SGST_AMT);
    }

    /**
     * Set IgstRate
     *
     * @param float $igstRate
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setIgstRate($igstRate)
    {
        return $this->setData(self::IGST_RATE, $igstRate);
    }

    /**
     * Get IgstRate
     *
     * @return float
     */
    public function getIgstRate()
    {
        return parent::getData(self::IGST_RATE);
    }

    /**
     * Set IgstAmt
     *
     * @param float $igstAmt
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setIgstAmt($igstAmt)
    {
        return $this->setData(self::IGST_AMT, $igstAmt);
    }

    /**
     * Get IgstAmt
     *
     * @return float
     */
    public function getIgstAmt()
    {
        return parent::getData(self::IGST_AMT);
    }

    /**
     * Set InvoiceAmt
     *
     * @param float $invoiceAmt
     * @return \Loom\VMS\Model\RoughEstimateItemInterface
     */
    public function setInvoiceAmt($invoiceAmt)
    {
        return $this->setData(self::INVOICE_AMT, $invoiceAmt);
    }

    /**
     * Get InvoiceAmt
     *
     * @return float
     */
    public function getInvoiceAmt()
    {
        return parent::getData(self::INVOICE_AMT);
    }
}

