<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * VendorCart RosourceModel Class
 */
class VendorCart extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_vendor_cart", "id");
    }
}

