<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * Vendor RosourceModel Class
 */
class Vendor extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_vendor", "id");
    }
}

