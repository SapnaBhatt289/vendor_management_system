<?php

namespace Loom\VMS\Block\Vendor\Order;

use Loom\VMS\Model\Repository\StockSheetRepository;
use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Helper\StoreConfig;

class Stock extends \Magento\Framework\View\Element\Template
{
    protected $helper;
    protected $stockRepo;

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
        array $data = []
    ) {
        $this->stockRepo = $stockRepo;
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
     * Get vendor order collection function
     *
     * @return void
     */
    public function getStockItemCollection()
    {
        try{
            $vendorId = $this->getVendorId();
            if(!$vendorId){
                return [];
            }
           if(!$this->_vendorStockItemLists) {
                $paramData = $this->getRequest()->getParams(); 
                $paramData['not_shipped'] = true;
                $this->_vendorStockItemLists = $this->stockRepo->getStockItemCollection($vendorId, $paramData);          
            }
        } catch(\Exception $e){
            $this->helper->logDataInLogger("vendorStockSheet : ".$e->getMessage());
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
                'vms.vendor.stock.sheet.item.pager'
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
