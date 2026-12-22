<?php

namespace Loom\VMS\Block\Vendor\Order;

use Loom\VMS\Model\ResourceModel\DeliveryChallan\CollectionFactory As DcCollFactory;
use Loom\VMS\Helper\StoreConfig;

class ReprintItem extends \Magento\Framework\View\Element\Template
{
    /**
     * @var \Loom\VMS\Model\ResourceModel\DeliveryChallan\Collection
     */
    protected $_vendorChallanList;
    /**
     * @var DcCollFactory
     */
    protected $dcCollFactory;
    protected $helper;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        StoreConfig $helper,
        DcCollFactory $dcCollFactory,
        array $data = []
    ) {
        $this->helper = $helper;
        $this->dcCollFactory = $dcCollFactory;
        parent::__construct($context, $data);
    }


    public function getDeliveryChallanCollection()
    {
        try{
            $vendorDcColl = $this->dcCollFactory->create();
            $vendorId = $this->helper->getVendorIdFromCookie(); 
            if(!$vendorId){
                return false;
            }
            if(!$this->_vendorChallanList) {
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

                $vendorDcColl->addFieldToFilter('vendor_id', $vendorId);
                if ($from || $to) {
                    $dateFilter = [];
                    if ($from) {
                        $dateFilter['from'] = $from;
                    }
                    if ($to) {
                        $dateFilter['to'] = $to;
                    }
                    $vendorDcColl->addFieldToFilter('main_table.created_at', $dateFilter);
                }   
                if($courier){
                    $vendorDcColl->addFieldToFilter('main_table.courier_partner', $courier);
                } 
                if($awb){
                    $vendorDcColl->addFieldToFilter('main_table.awb', ['like' => '%'.$awb.'%']);
                }  
                if($dcNumber){
                    $vendorDcColl->addFieldToFilter('main_table.dc_number', ['like' => '%'.$dcNumber.'%']);
                } 
                if($invoiceNumber){
                    $vendorDcColl->addFieldToFilter('main_table.invoice_number', ['like' => '%'.$invoiceNumber.'%']);
                }   
                if($itemCount){
                    $vendorDcColl->addFieldToFilter('main_table.item_count', $itemCount);
                } 
                
                switch ($status) {
                    case 'cancelled':
                        $vendorDcColl->addFieldToFilter('main_table.is_received', ['in' => [2, 3]]);
                        break;
                    case 'pending':
                        $vendorDcColl->addFieldToFilter('main_table.is_received', 0);
                        $vendorDcColl->addFieldToFilter('main_table.awb', ['null' => true]);
                        break;
                    case 'in_transit':
                        $vendorDcColl->addFieldToFilter('main_table.is_received', 0);
                        $vendorDcColl->addFieldToFilter('main_table.awb', ['null' => true]);
                        break;
                    case 'delivered':
                        $vendorDcColl->addFieldToFilter('main_table.is_received', 1);
                        break;                    
                } 
               
                $vendorDcColl->setOrder(
                    'main_table.id',
                    'desc'
                );
                $this->_vendorChallanList = $vendorDcColl;
            }    
        } catch(\Exception $e){
            $this->helper->logDataInLogger("getDeliveryChallanCollection : ".$e->getMessage());
        }       
        return $this->_vendorChallanList;        
    }

     /**
     * @return $this
     */
    protected function _prepareLayout()
    { 
        parent::_prepareLayout();
        $collection = $this->getDeliveryChallanCollection();
        if ($collection) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'vms.order.delivery.challan.pager'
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