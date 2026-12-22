<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * StockSheet RosourceModel Class
 */
class StockSheet extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_stock_sheet", "id");
    }
}

