<?php

namespace Loom\VMS\Block\Admin\Challan;

use Loom\VMS\Model\Repository\DeliveryChallanRepository;
use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Helper\StoreConfig;

class History extends \Magento\Framework\View\Element\Template
{
    protected $helper;
    protected $challanRepo;

     /**
     * @var \Loom\VMS\Model\ResourceModel\DeliveryChallan\Collection
     */
    protected $_vendorChallanLists;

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
        DeliveryChallanRepository $challanRepo,
        StoreConfig $helper,
        VendorRepository $vendorRepo,
        array $data = []
    ) {
        $this->challanRepo = $challanRepo;
        $this->helper = $helper;
        $this->vendorRepo = $vendorRepo;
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
    public function getVendorChallanCollection()
    { 
        try{
            $adminId = $this->getAdminId();
            if(!$adminId){
                return [];
            }
           if(!$this->_vendorChallanLists) { 
                $paramData = $this->getRequest()->getParams();
                $filterDataTo = '';
                $filterDataFrom = '';
                $courier = ''; 
                $awb = '';
                $dcNumber = '';
                $invoiceNumber = '';
                $itemCount = '';
                $status = '';
                $from = null;
                $to = null;

                if (isset($paramData['order_from_date'])) {
                    $filterDataFrom = $paramData['order_from_date'] != '' ? $paramData['order_from_date'] : '';
                }
                if (isset($paramData['order_to_date'])) {
                    $filterDataTo = $paramData['order_to_date'] != '' ? $paramData['order_to_date'] : '';
                }

                if ($filterDataTo) {
                    $todate = date_create($filterDataTo);
                    $to = date_format($todate, 'Y-m-d 23:59:59');
                }
                if ($filterDataFrom) {
                    $fromdate = date_create($filterDataFrom);
                    $from = date_format($fromdate, 'Y-m-d H:i:s');
                }
                
                if (isset($paramData['courier'])) {
                    $courier = $paramData['courier'] != ""?$paramData['courier']:"";
                }
                if (isset($paramData['awb'])) {
                    $awb = $paramData['awb'] != ""?$paramData['awb']:"";
                }
                if (isset($paramData['dc_number'])) {
                    $dcNumber = $paramData['dc_number'] != ""?$paramData['dc_number']:"";
                }
                if (isset($paramData['status'])) {
                    $status = $paramData['status'] != ""?$paramData['status']:"";
                }
                if (isset($paramData['invoice_number'])) {
                    $invoiceNumber = $paramData['invoice_number'] != ""?$paramData['invoice_number']:"";
                }
                if (isset($paramData['item_count'])) {
                    $itemCount = $paramData['item_count'] != ""?$paramData['item_count']:"";
                }
                
                // filter collection
                $dcColl = $this->challanRepo->collectionFactory->create()->setOrder('created_at', 'DESC');   

                if ($from || $to) {
                    $dateFilter = [];
                    if ($from) {
                        $dateFilter['from'] = $from;
                    }
                    if ($to) {
                        $dateFilter['to'] = $to;
                    }
                    $dcColl->addFieldToFilter('main_table.created_at', $dateFilter);
                }   
                if($courier){
                    $dcColl->addFieldToFilter('main_table.courier_partner', $courier);
                } 
                if($awb){
                    $dcColl->addFieldToFilter('main_table.awb', ['like' => '%'.$awb.'%']);
                }  
                if($dcNumber){
                    $dcColl->addFieldToFilter('main_table.dc_number', ['like' => '%'.$dcNumber.'%']);
                } 
                if($invoiceNumber){
                    $dcColl->addFieldToFilter('main_table.invoice_number', ['like' => '%'.$invoiceNumber.'%']);
                }   
                if($itemCount){
                    $dcColl->addFieldToFilter('main_table.item_count', $itemCount);
                } 
                
                switch ($status) {
                    case 'cancelled':
                        $dcColl->addFieldToFilter('main_table.is_received', ['in' => [2, 3]]);
                        break;
                    case 'pending':
                        $dcColl->addFieldToFilter('main_table.is_received', 0);
                        $dcColl->addFieldToFilter('main_table.awb', ['null' => true]);
                        break;
                    case 'in_transit':
                        $dcColl->addFieldToFilter('main_table.is_received', 0);
                        $dcColl->addFieldToFilter('main_table.awb', ['null' => true]);
                        break;
                    case 'delivered':
                        $dcColl->addFieldToFilter('main_table.is_received', 1);
                        break;                    
                } 
               
                // $dcColl->setOrder(
                //     'main_table.id',
                //     'desc'
                // );
                $this->_vendorChallanLists = $dcColl;
            }
        } catch(\Exception $e){
            $this->helper->logDataInLogger("vendor_list : ".$e->getMessage());
        }  
        return $this->_vendorChallanLists;        
    }
    
    /**
     * @return $this
     */
    protected function _prepareLayout()
    { 
        parent::_prepareLayout();
        $collection = $this->getVendorChallanCollection();
        if ($collection) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'vms.admin.vendor.challan.pager'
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

    /**
     * Vendor Name function
     *
     * @param int $vendorId
     * @return string
     */
    public function getVendorName($vendorId)
    {
        $vendorName = '';
        if($vendorId){
            $vendor = $this->vendorRepo->getById($vendorId);
            $vendorName = $vendor->getVendorName();
        }
        return $vendorName;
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
