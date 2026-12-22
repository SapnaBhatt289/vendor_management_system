<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * DeliveryChallanItem RosourceModel Class
 */
class DeliveryChallanItem extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_delivery_challan_item", "id");
    }
}

