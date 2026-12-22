<?php

namespace Loom\VMS\Block\Admin\Challan;

use Loom\VMS\Helper\StoreConfig;
use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Model\Repository\ReturnChallanRepository;
use Loom\VMS\Model\Repository\RoughtEstimateRepository;
use Loom\VMS\Model\Repository\DeliveryChallanRepository;

class PrintItem extends \Magento\Framework\View\Element\Template
{
    protected $helper;

    /**
     * @var VendorRepository
     */
    protected $vendorRepo;

    /**
     * @var ReturnChallanRepository
     */
    protected $returnChallanRepo;

    /**
     * @var RoughtEstimateRepository
     */
    protected $estimateRepo;

     /**
     * @var DeliveryChallanRepository
     */
    protected $dcRepo;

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
        ReturnChallanRepository $returnChallanRepo,
        RoughtEstimateRepository $estimateRepo,
        DeliveryChallanRepository $dcRepo,
        array $data = []
    ) {
        $this->vendorRepo = $vendorRepo;
        $this->helper = $helper;
        $this->returnChallanRepo = $returnChallanRepo;
        $this->estimateRepo = $estimateRepo;
        $this->dcRepo = $dcRepo;
        parent::__construct($context, $data);
    }

    /**
     * Get vendor id function
     *
     * @return int
     */
    public function getVendorId()
    {
        $vendorId = $this->getRequest()->getParam('vendor_id');
        return $vendorId;
    }

    protected function getVendor()
    {
        $vendorId = $this->getRequest()->getParam('vendor_id'); 
        $vendorModel = $this->vendorRepo->getById($vendorId);
        return $vendorModel;
    }

    /**
     * Get Return challan Details function
     *
     * @return array
     */
    public function getReturnChallanDetails()
    {
        $vendorModel = $this->getVendor();
        $challanId = $this->getRequest()->getParam('rc_id');
        $challanColl = $this->returnChallanRepo->getList($challanId);
        return [$vendorModel, $challanColl];
    }
    
    /**
     * Get Vendor challan item function
     *
     * @return array
     */
    public function getVendorChallanData()
    {
        $vendorModel = $this->getVendor();
        $isRoughEstimate = $this->getRequest()->getParam('re_id');
        if($isRoughEstimate){
            $challanColl = $this->estimateRepo->getList($isRoughEstimate);
        }
        $isDC = $this->getRequest()->getParam('dc_id');
        if($isDC){
            $challanColl = $this->dcRepo->getList($isDC);
        }

        return [$vendorModel, $challanColl];
    }

    /**
     * Get State name function
     *
     * @param string $code
     * @return string
     */
    public function getStateName($code)
    {
       return $this->helper->getStateName($code);
    }

    /**
     * Get number in words function
     *
     * @param int $number
     * @return string
     */
    public function NumberintoWords($number)
    {
        return $this->helper->NumberintoWords($number);
    }
}
