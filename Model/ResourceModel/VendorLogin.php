<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * VendorLogin RosourceModel Class
 */
class VendorLogin extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_user", "id");
    }
}

