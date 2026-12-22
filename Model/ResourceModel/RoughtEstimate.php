<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * RoughtEstimate RosourceModel Class
 */
class RoughtEstimate extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_rough_estimate", "id");
    }
}

