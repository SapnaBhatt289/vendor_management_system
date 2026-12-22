<?php

namespace Loom\VMS\Block\Vendor\Order;

use Loom\VMS\Model\Repository\SalesOrderItemRepository;
use Loom\VMS\Helper\StoreConfig;

class History extends \Magento\Framework\View\Element\Template
{
    protected $helper;
    protected $itemRepo;

     /**
     * @var \Loom\VMS\Model\ResourceModel\SalesOrderItem\Collection
     */
    protected $_vendorItemLists;

   /**
    * Construct function
    *
    * @param \Magento\Framework\View\Element\Template\Context $context
    * @param LoomItemCollFactory $itemCollFactory
    * @param LoomOrderFactory $orderCollFactory
    * @param Logger $logger
    * @param StoreConfig $helper
    * @param array $data
    */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        SalesOrderItemRepository $itemRepo,
        StoreConfig $helper,
        array $data = []
    ) {
        $this->itemRepo = $itemRepo;
        $this->helper = $helper;
        parent::__construct($context, $data);
    }

    /**
     * Get vendor id function
     *
     * @return int
     */
    public function getVendorId()
    {
        $vendorId = $this->helper->getVendorIdFromCookie();
        return $vendorId;
    }

    /**
     * Get User Id function
     *
     * @return int
     */
    public function getUserId()
    {
        $userId = $this->helper->getUserId();
        return $userId;
    }

      /**
     * Get User Id function
     *
     * @return int
     */
    public function getUserPermission()
    {
        $permission = $this->helper->getUserPermission();
        return $permission;
    }
    /**
     * Get vendor order collection function
     *
     * @return void
     */
    public function getOrderItemCollection()
    {
        try{
            $vendorId = $this->getVendorId();
            if(!$vendorId){
                return false;
            }
           if(!$this->_vendorItemLists) {
                $paramData = $this->getRequest()->getParams();
                $this->_vendorItemLists = $this->itemRepo->getOrderItemCollection($vendorId, $paramData);          
            }
        } catch(\Exception $e){
            $this->helper->logDataInLogger("vendor_order_history getAllItems : ".$e->getMessage());
        }
        return $this->_vendorItemLists;        
    }
    
    /**
     * @return $this
     */
    protected function _prepareLayout()
    { 
        parent::_prepareLayout();
        $collection = $this->getOrderItemCollection();
        if ($collection) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'vms.order.item.pager'
            )->setCollection(
                $collection
            );
            $this->setChild('pager', $pager);
            $collection->load();
        }

        return $this;
    }

    /**
     * @return string
     */
    public function getPagerHtml()
    {
        return $this->getChildHtml('pager');
    }

    /**
     * @return string
     */
    public function getCurrentUrl()
    {
        return $this->_urlBuilder->getCurrentUrl(); // Give the current url of recently viewed page
    }

    /**
     * @return string
     */
    // public function getFormatedPrice($price = 0)
    // {
    //     return $this->_order->formatPrice($price);
    // }

    /**
     * @return string
     */
    public function getFormateDate($date)
    {
        try {
            $fromdate = date_create($date);
            $filterDateFromPost = date_format($fromdate, 'd-m-y');
            return $filterDateFromPost;
        } catch (\Exception $e) {
            return '';
        }
    }

    /**
     * Get Product Image function
     *
     * @param int $productId
     * @return string
     */
    public function getProductImage($productId)
    {
        $imgParam = $this->helper->getProductImage($productId);
        return $imgParam;
    }

    /**
     * Get product size function
     *
     * @param array $productOptions
     * @return string
     */
    public function getItemSize($productOptions)
    {
        $size = null;
        if ($productOptions) {
            $decodedOptions = @unserialize($productOptions);

            if (isset($decodedOptions['attributes_info']) && is_array($decodedOptions['attributes_info'])) {
                foreach ($decodedOptions['attributes_info'] as $attribute) {
                    if (strtolower($attribute['label']) == 'size') {
                        $size = $attribute['value'];
                        break;
                    }
                }
            }
        }
        return $size;
    }

    /**
     * Show country and state function
     *
     * @return Bool
     */
    public function enableColumn()
    {
        return $this->helper->enableColumn();
    }

    /**
     * Get all filter function
     *
     * @param array $paramData
     * @return array
     */
    public function getFilterValues()
    {
        $paramData = $this->getRequest()->getParams();
        $filters = $this->helper->getFilterValues($paramData);       
        return $filters;
    }

    /**
     * Get active filters function
     *
     * @param array $filters
     * @return array
     */
    public function getActiveFilters()
    {
        $filters = $this->getFilterValues();
        $active = $this->helper->getActiveFilters($filters);    
        return $active;
    }

}
