<?php

namespace Loom\VMS\Block\Admin\Vendor;

use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Helper\StoreConfig;

class History extends \Magento\Framework\View\Element\Template
{
    protected $helper;
    protected $vendorRepo;

     /**
     * @var \Loom\VMS\Model\ResourceModel\SalesOrderItem\Collection
     */
    protected $_vendorLists;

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
        VendorRepository $vendorRepo,
        StoreConfig $helper,
        array $data = []
    ) {
        $this->vendorRepo = $vendorRepo;
        $this->helper = $helper;
        parent::__construct($context, $data);
    }

    /**
     * Get admin Id function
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
    public function getVendorCollection()
    { 
        try{
            $adminId = $this->getAdminId();
            if(!$adminId){
                return [];
            }
           if(!$this->_vendorLists) { 
                $paramData = $this->getRequest()->getParams();
                $this->_vendorLists = $this->vendorRepo->getList($paramData);          
            }
        } catch(\Exception $e){
            $this->helper->logDataInLogger("vendor_list : ".$e->getMessage());
        }
        return $this->_vendorLists;        
    }
    
    /**
     * @return $this
     */
    protected function _prepareLayout()
    { 
        parent::_prepareLayout();
        $collection = $this->getVendorCollection();
        if ($collection) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'vms.admin.vendor.pager'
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
}
