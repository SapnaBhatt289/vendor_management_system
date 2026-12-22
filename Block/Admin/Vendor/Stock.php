<?php

namespace Loom\VMS\Block\Admin\Vendor;

use Loom\VMS\Model\Repository\StockSheetRepository;
use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Helper\StoreConfig;
use Magento\Backend\Model\Url;

class Stock extends \Magento\Framework\View\Element\Template
{
    protected $helper;
    protected $stockRepo;
    public $backendUrl;
    public $vendorRepo;

     /**
     * @var \Loom\VMS\Model\ResourceModel\StockSheet\Collection
     */
    protected $_vendorStockItemLists;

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
        StockSheetRepository $stockRepo,
        StoreConfig $helper,
        Url $backendUrl,
        VendorRepository $vendorRepo,
        array $data = []
    ) {
        $this->stockRepo = $stockRepo;
        $this->helper = $helper;
        $this->backendUrl = $backendUrl;
        $this->vendorRepo = $vendorRepo;
        parent::__construct($context, $data);
    }

    /**
     * Get vendor id function
     *
     * @return int
     */
    public function getAdminId()
    {
        $adminId = $this->helper->getAdminIdFromCookie();
        return $adminId;
    }

    /**
     * Get vendor order collection function
     *
     * @return void
     */
    public function getStockItemCollection()
    {
        try{
            $adminId = $this->getAdminId();
            if(!$adminId){
                return [];
            }
           if(!$this->_vendorStockItemLists) {
                $paramData = $this->getRequest()->getParams(); 
                $vendorId = $paramData['vendor_id'];
                $paramData['not_shipped'] = true;
                $this->_vendorStockItemLists = $this->stockRepo->getStockItemCollection($vendorId, $paramData);          
            }
        } catch(\Exception $e){
            $this->helper->logDataInLogger("order_history : ".$e->getMessage());
        }
        return $this->_vendorStockItemLists;        
    }
    
    /**
     * @return $this
     */
    protected function _prepareLayout()
    { 
        parent::_prepareLayout();
        $collection = $this->getStockItemCollection();
        if ($collection) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'vms.vendor.stock.item.pager'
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
    public function getFormateDate($date, $formate = true, $addInterval = false)
    {
        try {
            $fromdate = new \DateTime($date);
            if($addInterval){
                $fromdate->add(new \DateInterval('PT330M')); 
            }            
            if($formate){
                return $fromdate->format('d M Y');
            } else {
                return $fromdate->format('Y-m-d H:i:s');               
            }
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
    public function getProductImage($sku)
    {
        $imgParam = $this->helper->getProductImage($sku, true);
        return $imgParam;
    }

    /**
     * Get registered vendor function
     *
     * @return array
     */
    public function getRegisteredVendor()
    {
        $vendorList = [];
        $vendorColl = $this->vendorRepo->getList();
        foreach($vendorColl as $vendor){
            $vendorList[] = [
                'value' => $vendor->getId(),
                'label' => $vendor->getVendorName()
            ];
        }
        return $vendorList;
    }

    /**
     * Get vendor reallotment status function
     *
     * @param int $vendorId
     * @return array
     */
    public function getVendorReallotmentStatus($vendorId)
    {
        $vendor = $this->vendorRepo->getById($vendorId);
        $reallotStatus = $vendor->getReallotmentStatus();
        $status = [];
        if($reallotStatus){
            $status = array_flip(explode(',', $reallotStatus));
            if(isset($status['exclude'])){
                return false;
            }
        }
        return true;        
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
