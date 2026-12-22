<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * RoughEstimateItem RosourceModel Class
 */
class RoughEstimateItem extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_rough_estimate_item", "id");
    }
}

