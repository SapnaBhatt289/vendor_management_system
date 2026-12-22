<?php
namespace Loom\VMS\Model\ResourceModel;

/**
 * SalesOrderItem RosourceModel Class
 */
class SalesOrderItem extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_sales_order_item", "id");
    }
}

