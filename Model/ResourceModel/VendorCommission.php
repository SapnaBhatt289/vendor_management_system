<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * VendorCommission RosourceModel Class
 */
class VendorCommission extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_commission", "id");
    }
}

