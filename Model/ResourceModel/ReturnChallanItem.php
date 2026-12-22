<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * ReturnChallanItem RosourceModel Class
 */
class ReturnChallanItem extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_return_challan_item", "id");
    }
}

