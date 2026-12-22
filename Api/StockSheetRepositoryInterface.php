<?php

namespace Loom\VMS\Api;

/**
 * StockSheetRepository Repository Interface
 */
interface StockSheetRepositoryInterface
{
    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\StockSheet
     */
    public function getById($id);
    /**
     * Save
     *
     * @param \Loom\VMS\Model\StockSheet $subject
     * @return \Loom\VMS\Model\StockSheet
     */
    public function save(\Loom\VMS\Model\StockSheet $subject);

     /**
     * Delete
     *
     * @param \Loom\VMS\Model\StockSheet $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\StockSheet $subject);

     /**
     * Delete by id
     *
     * @param int $id
     * @return boolean
     */
    public function deleteById($id);

    /**
     * @return \Loom\VMS\Model\StockSheet
     */
    public function getEmptyModel();

     /**
     * GetStockItemCollection function
     *
     * @param int $vendorId
     * @param array $params
     * @return \Loom\VMS\Model\StockSheet
     */
    public function getStockItemCollection($vendorId, $params);
}

