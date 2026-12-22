<?php

namespace Loom\VMS\Api\Data;

/**
 * RoughEstimateItem Model Interface
 */
interface RoughEstimateItemInterface
{
    public const CREATED_AT = 'created_at';

    public const ID = 'id';

    public const RE_ID = 're_id';

    public const ITEM_ID = 'item_id';

    public const ITEM_NAME = 'item_name';

    public const SKU = 'sku';

    public const SIZE = 'size';

    public const HSN_CODE = 'hsn_code';

    public const QTY_ORDERED = 'qty_ordered';

    public const COST_TO_LOOM = 'cost_to_loom';

    public const TAXABLE_AMT = 'taxable_amt';

    public const CGST_RATE = 'cgst_rate';

    public const CGST_AMT = 'cgst_amt';

    public const SGST_RATE = 'sgst_rate';

    public const SGST_AMT = 'sgst_amt';

    public const IGST_RATE = 'igst_rate';

    public const IGST_AMT = 'igst_amt';

    public const INVOICE_AMT = 'invoice_amt';

    /**
     * Set CreatedAt
     *
     * @param string $createdAt
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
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
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setId($id);
    /**
     * Get Id
     *
     * @return int
     */
    public function getId();
    /**
     * Set ReId
     *
     * @param int $reId
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setReId($reId);
    /**
     * Get ReId
     *
     * @return int
     */
    public function getReId();
    /**
     * Set ItemId
     *
     * @param int $itemId
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setItemId($itemId);
    /**
     * Get ItemId
     *
     * @return int
     */
    public function getItemId();
    /**
     * Set ItemName
     *
     * @param string $itemName
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setItemName($itemName);
    /**
     * Get ItemName
     *
     * @return string
     */
    public function getItemName();
    /**
     * Set Sku
     *
     * @param string $sku
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setSku($sku);
    /**
     * Get Sku
     *
     * @return string
     */
    public function getSku();
    /**
     * Set Size
     *
     * @param string $size
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setSize($size);
    /**
     * Get Size
     *
     * @return string
     */
    public function getSize();
    /**
     * Set HsnCode
     *
     * @param string $hsnCode
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setHsnCode($hsnCode);
    /**
     * Get HsnCode
     *
     * @return string
     */
    public function getHsnCode();
    /**
     * Set QtyOrdered
     *
     * @param float $qtyOrdered
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setQtyOrdered($qtyOrdered);
    /**
     * Get QtyOrdered
     *
     * @return float
     */
    public function getQtyOrdered();
    /**
     * Set CostToLoom
     *
     * @param float $costToLoom
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setCostToLoom($costToLoom);
    /**
     * Get CostToLoom
     *
     * @return float
     */
    public function getCostToLoom();
    /**
     * Set TaxableAmt
     *
     * @param float $taxableAmt
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setTaxableAmt($taxableAmt);
    /**
     * Get TaxableAmt
     *
     * @return float
     */
    public function getTaxableAmt();
    /**
     * Set CgstRate
     *
     * @param float $cgstRate
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setCgstRate($cgstRate);
    /**
     * Get CgstRate
     *
     * @return float
     */
    public function getCgstRate();
    /**
     * Set CgstAmt
     *
     * @param float $cgstAmt
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setCgstAmt($cgstAmt);
    /**
     * Get CgstAmt
     *
     * @return float
     */
    public function getCgstAmt();
    /**
     * Set SgstRate
     *
     * @param float $sgstRate
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setSgstRate($sgstRate);
    /**
     * Get SgstRate
     *
     * @return float
     */
    public function getSgstRate();
    /**
     * Set SgstAmt
     *
     * @param float $sgstAmt
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setSgstAmt($sgstAmt);
    /**
     * Get SgstAmt
     *
     * @return float
     */
    public function getSgstAmt();
    /**
     * Set IgstRate
     *
     * @param float $igstRate
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setIgstRate($igstRate);
    /**
     * Get IgstRate
     *
     * @return float
     */
    public function getIgstRate();
    /**
     * Set IgstAmt
     *
     * @param float $igstAmt
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setIgstAmt($igstAmt);
    /**
     * Get IgstAmt
     *
     * @return float
     */
    public function getIgstAmt();
    /**
     * Set InvoiceAmt
     *
     * @param float $invoiceAmt
     * @return \Loom\VMS\Api\Data\RoughEstimateItemInterface
     */
    public function setInvoiceAmt($invoiceAmt);
    /**
     * Get InvoiceAmt
     *
     * @return float
     */
    public function getInvoiceAmt();
}

