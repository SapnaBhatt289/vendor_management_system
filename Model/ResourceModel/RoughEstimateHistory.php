<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * RoughEstimateHistory RosourceModel Class
 */
class RoughEstimateHistory extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_rough_estimate_history", "id");
    }
}

