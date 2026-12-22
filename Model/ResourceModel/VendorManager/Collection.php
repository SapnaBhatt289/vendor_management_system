<?php

namespace Loom\VMS\Model\ResourceModel\VendorManager;

/**
 * VendorManager Collection Class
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
            \Loom\VMS\Model\VendorManager::class,
            \Loom\VMS\Model\ResourceModel\VendorManager::class
        );
        $this->_map['fields']['entity_id'] = 'main_table.id';
    }
}

