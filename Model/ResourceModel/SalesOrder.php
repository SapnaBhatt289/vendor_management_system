<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * SalesOrder RosourceModel Class
 */
class SalesOrder extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_sales_order", "id");
    }
}

