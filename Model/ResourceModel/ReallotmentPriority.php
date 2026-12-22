<?php

namespace Loom\VMS\Model\ResourceModel;

/**
 * ReallotmentPriority RosourceModel Class
 */
class ReallotmentPriority extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init("loom_vms_reallotment_priority", "id");
    }
}

