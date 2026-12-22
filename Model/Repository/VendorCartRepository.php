<?php

namespace Loom\VMS\Model\Repository;

/**
 * VendorCartRepository Repo Class
 */
class VendorCartRepository implements \Loom\VMS\Api\VendorCartRepositoryInterface
{
    protected $modelFactory = null;

    protected $collectionFactory = null;

    /**
     * Initialize
     *
     * @param \Loom\VMS\Model\VendorCartFactory $modelFactory
     * @param \Loom\VMS\Model\ResourceModel\VendorCart\CollectionFactory
     * $collectionFactory
     */
    public function __construct(\Loom\VMS\Model\VendorCartFactory $modelFactory, \Loom\VMS\Model\ResourceModel\VendorCart\CollectionFactory $collectionFactory)
    {
        $this->modelFactory = $modelFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get by id
     *
     * @param int $id
     * @return \Loom\VMS\Model\VendorCart
     */
    public function getById($id)
    {
        $model = $this->modelFactory->create()->load($id);
        if (!$model->getId()) {
            throw new \Magento\Framework\Exception\NoSuchEntityException(
                __('The data with the "%1" ID doesn\'t exist.', $id)
            );
        }
        return $model;
    }

    /**
     * Get by parent id
     *
     * @param int $parentId
     * @return \Loom\VMS\Model\VendorCart
     */
    public function getByParentId($parentId)
    {
        $collection = $this->collectionFactory->create()->addFieldToFilter('parent_id', ['eq' => $parentId]);
        return $collection;
    }


    /**
     * Save
     *
     * @param \Loom\VMS\Model\VendorCart $subject
     * @return \Loom\VMS\Model\VendorCart
     */
    public function save(\Loom\VMS\Model\VendorCart $subject)
    {
        try {
            $subject->save();
        } catch (\Exception $exception) {
             throw new \Magento\Framework\Exception\CouldNotSaveException(__($exception->getMessage()));
        }
        return $subject;
    }

    /**
     * Get list
     */
    public function getList()
    {
        $collection = $this->collectionFactory->create();        
        return $collection;
    }

    /**
     * Delete
     *
     * @param \Loom\VMS\Model\VendorCart $subject
     * @return boolean
     */
    public function delete(\Loom\VMS\Model\VendorCart $subject)
    {
        try {
            $subject->delete();
        } catch (\Exception $exception) {
            throw new \Magento\Framework\Exception\CouldNotDeleteException(__($exception->getMessage()));
        }
        return true;
    }

    /**
     * Delete by id
     *
     * @param int $id
     * @return boolean
     */
    public function deleteById($id)
    {
        return $this->delete($this->getById($id));
    }

    /**
     * Get empty model
     *
     * @return \Loom\VMS\Model\VendorCart
     */
    public function getEmptyModel()
    {
        return $this->modelFactory->create();
    }

    /**
     * Get Cart collection function
     *
     * @return \Loom\VMS\Model\VendorCart
     */
    public function getCartItemCollection($vendorId ,$filterParam = [])
    { 
        try{
            $filterItemId = '';
            $filterSku = '';
            $filterDataTo = '';
            $filterDataFrom = '';
            $userId = '';
            $from = null;
            $to = null;

            if (isset($filterParam['item_id'])) {
                $filterItemId = $filterParam['item_id'] != '' ? $filterParam['item_id'] : '';
            }
            if (isset($filterParam['item_sku'])) {
                $filterSku = $filterParam['item_sku'] != '' ? $filterParam['item_sku'] : '';
            }
            if (isset($filterParam['order_from_date'])) {
                $filterDataFrom = $filterParam['order_from_date'] != '' ? $filterParam['order_from_date'] : '';
            }
            if (isset($filterParam['user_id'])) {
                $userId = $filterParam['user_id'] != '' ? $filterParam['user_id'] : '';
            }
            if (isset($filterParam['order_to_date'])) {
                $filterDataTo = $filterParam['order_to_date'] != '' ? $filterParam['order_to_date'] : '';
            }
            if ($filterDataTo) {
                $todate = date_create($filterDataTo);
                $to = date_format($todate, 'Y-m-d 23:59:59');
            }
            if ($filterDataFrom) {
                $fromdate = date_create($filterDataFrom);
                $from = date_format($fromdate, 'Y-m-d H:i:s');
            }
            $cartItemList = $this->collectionFactory->create();

            // JOIN FIRST
            $itemTable = $cartItemList->getTable('loom_sales_order_item');
            $cartItemList->getSelect()->join(
                $itemTable . ' as lsoi',
                'main_table.parent_id = lsoi.id',
                [
                    'item_id' => 'lsoi.item_id',
                    'item_name' => 'lsoi.item_name',
                    'parent_sku' => 'lsoi.parent_sku',
                    'hsn_code' => 'lsoi.hsn_code',
                    'domestic_price' => 'lsoi.domestic_price',
                    'cost_to_loom' => 'lsoi.cost_to_loom',
                    'product_id' => 'lsoi.product_id',
                    'product_options' => 'lsoi.product_options',
                    'qty_ordered' => 'lsoi.qty_ordered',
                    'tax_rate' => 'lsoi.tax_rate',
                    'allot_status' => 'lsoi.allot_status'
                ]
            );

            $orderTable = $cartItemList->getTable('loom_sales_order');
            $cartItemList->getSelect()->join(
                $orderTable . ' as lso',
                'lsoi.parent_id = lso.id',
                [
                    'customer_lastname' => 'lso.customer_lastname',
                ]
            );
            
            // APPLY FILTERS AFTER JOIN
            $cartItemList->addFieldToFilter('main_table.vendor_id', $vendorId);
            
            if ($filterItemId) {
                $cartItemList->addFieldToFilter('lsoi.item_id', $filterItemId);
            }
            if ($filterSku) {
                $cartItemList->addFieldToFilter('lsoi.parent_sku', ['like' => '%'. $filterSku. '%']);
            }

            if($userId){
                $cartItemList->addFieldToFilter('main_table.user_id', $userId);
            }

            if ($from || $to) {
                $dateFilter = [];
                if ($from) {
                    $dateFilter['from'] = $from;
                }
                if ($to) {
                    $dateFilter['to'] = $to;
                }
                $cartItemList->addFieldToFilter('lso.created_at', $dateFilter);
            }

            // ORDER AFTER JOIN
            $cartItemList->setOrder('lsoi.created_at', 'desc');                       
        } catch(\Exception $e){
            throw new \Magento\Framework\Exception\NoSuchEntityException(
                __($e->getMessage())
            );
        } 
        return $cartItemList;       
    }

    /**
     * Get collection count function
     *
     * @return int
     */
    public function getitemNotificationCount($vendorId, $param)
    {
        return $this->getCartItemCollection($vendorId, $param)->getSize();
    }

}

