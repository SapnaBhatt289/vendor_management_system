<?php

namespace Loom\VMS\Block\Vendor\Order;

use Loom\VMS\Model\Repository\VendorCartRepository as CartRepository;
use Loom\VMS\Helper\StoreConfig;
use Loom\VMS\Model\Repository\RoughtEstimateRepository;
use Loom\VMS\Model\Repository\VendorRepository;

class CartItem extends \Magento\Framework\View\Element\Template
{
    protected $helper;

    protected $cartRepository;
     /**
     * @var \Loom\VMS\Model\ResourceModel\SalesOrderItem\Collection
     */
    protected $_vendorCartItemLists;

    /**
     * @var RoughtEstimateRepository
     */
    protected $estimateRepo;

    /**
     * @var VendorRepository
     */
    protected $vendorRepo;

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
        CartRepository $cartRepository,
        StoreConfig $helper,
        RoughtEstimateRepository $estimateRepo,
        VendorRepository $vendorRepo,
        array $data = []
    ) {
        $this->cartRepository = $cartRepository;
        $this->helper = $helper;
        $this->estimateRepo = $estimateRepo;
        $this->vendorRepo = $vendorRepo;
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

    public function getUserId()
    {
        $userId = $this->helper->getUserId();  
        return $userId;
    }

    /**
     * Get User permission function
     *
     * @return int
     */
    public function getUserPermission()
    {
        $permission = $this->helper->getUserPermission();
        return $permission;
    }
    
    /**
     * Get Cart item function
     *
     * @return void
     */
    public function getCartItemCollection()
    {
        try{           
            $vendorId = $this->getVendorId();
            if(!$vendorId){
                return [];
            }
           if(!$this->_vendorCartItemLists) { 
                $userId = $this->getUserId();        
                $paramData = $this->getRequest()->getParams();   
                $paramData['user_id'] = $userId; 
                $this->_vendorCartItemLists = $this->cartRepository->getCartItemCollection($vendorId, $paramData);
            }
        } catch(\Exception $e){
            $this->helper->logDataInLogger("vendor_cart_order_history getCartItemCollection : ".$e->getMessage());
        }
        return $this->_vendorCartItemLists;        
    }

    /**
     * @return $this
     */
    protected function _prepareLayout()
    { 
        parent::_prepareLayout();
        $collection = $this->getCartItemCollection();
        if ($collection) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'vms.order.cart.item.pager'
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
            $filterDateFromPost = date_format($fromdate, 'Y-m-d H:i:s');
            return $filterDateFromPost;
        } catch (\Exception $e) {
            return '';
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $productId
     * @return void
     */
    public function getProductImage($productId)
    {
        $imgParam = $this->helper->getProductImage($productId);
        return $imgParam;
    }

    /**
     * Undocumented function
     *
     * @param [type] $productOptions
     * @return void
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
     * Is rough estimate is done function
     *
     * @return boolean
     */
    public function getRoughEstimateData()
    {
        $status = 0;
        $userId = $this->getUserId();
        $vendorId = $this->getVendorId();
        $estimate = $this->estimateRepo->getByVendorId($vendorId, $userId)->getFirstItem();         
        return $estimate;
    }

    /**
     * Get Vendor Details function
     *
     * @return array
     */
    public function vendorDetails()
    {
        $return = [];
        $vendorId = $this->getVendorId();
        if($vendorId){
            $vendorModel = $this->vendorRepo->getById($vendorId);
            $return = [
                'venor_name' => $vendorModel->getVendorName(),
                'address' => $vendorModel->getBillingAddrss(),
                'gstin' => $vendorModel->getGstNumber(),
                'state' => $vendorModel->getState()
            ];
        }
        return $return;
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
