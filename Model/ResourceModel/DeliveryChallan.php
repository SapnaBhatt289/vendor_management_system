<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * DeliveryChallan RosourceModel Class
 */
class DeliveryChallan extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_delivery_challan", "id");
    }
}

