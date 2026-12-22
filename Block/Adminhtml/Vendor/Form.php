<?php

namespace Loom\VMS\Block\Adminhtml\Vendor;

use Loom\VMS\Model\Repository\VendorLoginRepository;
use Loom\VMS\Model\Repository\CommissionRepository;

class Form extends \Magento\Backend\Block\Template
{
    /**
     * @var \Magento\Framework\Json\Helper\Data
     */
    protected $jsonHelper;

    /**
     * @var VendorLoginRepository
     */
    protected $vendorLoginRepo;

    /**
     * @var CommissionRepository
     */
    protected $vendorCommissionRepo;

    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Json\Helper\Data $jsonHelper,
        VendorLoginRepository $vendorLoginRepo,
        CommissionRepository $vendorCommissionRepo,
        array $data = []
    ){
        $this->jsonHelper = $jsonHelper;
        $this->vendorLoginRepo = $vendorLoginRepo;
        $this->vendorCommissionRepo = $vendorCommissionRepo;
        parent::__construct($context, $data);
    }

    public function getId()
    {
        return $this->getRequest()->getParam('id');
    }
    /**
     * Get json helper
     *
     * @return \Magento\Framework\Json\Helper\Data
     */
    public function getJsonHelper()
    {
        return $this->jsonHelper;
    }

    public function getVendorPhoneNumber()
    {
        $firstRow = [];
        $restData = [];
        $vendorId = $this->getId();
        $vendorLoginColl = $this->vendorLoginRepo->getByParentId($vendorId);
        $loginColl = $vendorLoginColl->getData();
        if($loginColl){
            $firstRow = $loginColl[0];
            unset($loginColl[0]);
            $restData = $loginColl;
        }
        return[$firstRow, $restData];
    }

    public function getCommissionData()
    {
        $firstRow = [];
        $restData = [];
        $vendorId = $this->getId();
        $commissionColl = $this->vendorCommissionRepo->getByParentId($vendorId);
        $coll = $commissionColl->getData();
        if($coll){
            $firstRow = $coll[0];
            unset($coll[0]);
            $restData = $coll;
        }
        return[$firstRow, $restData];
    }
}