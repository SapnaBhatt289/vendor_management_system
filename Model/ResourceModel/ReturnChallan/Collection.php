<?php

namespace Loom\VMS\Model\ResourceModel\ReturnChallan;

/**
 * ReturnChallan Collection Class
 */
class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    protected $_idFieldName = 'id';

    /**
     * Initialize resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init(
            \Loom\VMS\Model\ReturnChallan::class,
            \Loom\VMS\Model\ResourceModel\ReturnChallan::class
        );
        $this->_map['fields']['entity_id'] = 'main_table.id';
    }
}

