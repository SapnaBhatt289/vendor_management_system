<?php

namespace Loom\VMS\Ui\Component\DataProvider\Grid;

use Magento\Framework\Stdlib\CookieManagerInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Loom\VMS\Model\ResourceModel\SalesOrderItem\Collection as ItemColl;
use Loom\VMS\Model\ResourceModel\SalesOrderItem\CollectionFactory;
use Loom\VMS\Model\ResourceModel\SalesOrder\CollectionFactory as OrderFactory;
use Loom\VMS\Logger\Logger;

/**
 * Class OrdersHistoryDataProvider
 */
class OrdersHistoryDataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /*
     * @var CookieManagerInterface
     */
    protected $customCookieManager;

    /**
     * @var EncryptorInterface
     */
    protected $encryptor;

    /**
     * @var ItemColl
     */
    protected $itemColl;

    /**
     * @var CollectionFactory
     */
    protected $itemCollFactory;

     /**
     * @var OrderFactory
     */
    protected $orderFactory;


    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CookieManagerInterface $customCookieManager,
        EncryptorInterface $encryptor,
        ItemColl $itemColl,
        CollectionFactory $itemCollFactory,
        OrderFactory $orderFactory,
        Logger $logger,
        array $meta = [],
        array $data = []
    ) {
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);

        $encryptedId = $customCookieManager->getCookie('loom_vendor'); 
        if($encryptedId){
            $vendorId = $encryptor->decrypt($encryptedId);
            if($vendorId){
                $loomOrderTable = $itemColl->getTable('loom_sales_order');
                $vendorSalesList = $itemCollFactory->create()
                                ->addFieldToFilter('vendor_id', $vendorId);
                $vendorSalesList->getSelect()
                ->join(
                    $loomOrderTable.' as lso',
                    'main_table.parent_id = lso.id',
                    [
                        'increment_id' => 'lso.increment_id',
                        'order_id' => 'lso.order_id',
                        'customer_lastname' => 'lso.customer_lastname',
                        'order_date' => 'lso.order_date',

                    ]
                );

            }
        }
        $this->collection = $vendorSalesList;
    }
}