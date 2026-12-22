<?php
namespace Loom\VMS\Model\ResourceModel\SalesOrderItem;

/**
 * SalesOrderItem Collection Class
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
            \Loom\VMS\Model\SalesOrderItem::class,
            \Loom\VMS\Model\ResourceModel\SalesOrderItem::class
        );
        $this->_map['fields']['id'] = 'main_table.id';
    }
}

