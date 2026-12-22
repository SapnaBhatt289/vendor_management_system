<?php

namespace Loom\VMS\Controller\Admin\Vendor;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\RequestInterface;
use Loom\VMS\Helper\StoreConfig;
use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;

class Order extends Action
{
   /**
     * @var PageFactory
     */
    protected $_resultPageFactory;

    /**
     * @var StoreConfig
     */
    protected $helper;

    /**
     * @var VendorRepository
     */
    protected $vendorRepo;
   
    /**
     * @var SalesOrderItemRepository
     */
    protected $salesItemRepo;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        StoreConfig $helper,
        VendorRepository $vendorRepo,
        SalesOrderItemRepository $salesItemRepo
    ) {       
        $this->_resultPageFactory = $resultPageFactory;
        $this->helper = $helper;
        $this->vendorRepo = $vendorRepo;
        $this->salesItemRepo = $salesItemRepo;
        parent::__construct($context);
    }

    /**
     * Seller's order history page.
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $isAdmin = $this->helper->isAdminLoggedIn();
        if ($isAdmin == 1) {
            $param = $this->getRequest()->getParams();
            if ($param['vendor_id']) {
                $vendorId = $param['vendor_id'];
                if($vendorId){
                    $vendorModel = $this->vendorRepo->getById($vendorId);
                    if($vendorModel){

                         // update item ontime_status for allot_status 0 & 1
                        $ontimeUpdatedAt = $vendorModel->getOntimeUpdatedAt() ?? ''; 
                        $todayDate = date('Y-m-d');
                        if(strtotime($todayDate) != strtotime($ontimeUpdatedAt)){
                            $this->salesItemRepo->UpdateOntimeStatus($vendorId);
                            $vendorModel->setOntimeUpdatedAt($todayDate)->save();
                        }
                        
                        $vendorName = $vendorModel->getVendorName();
                        $title = $vendorName.' - Order History';
                        $resultPage = $this->_resultPageFactory->create();          
                        $resultPage->getConfig()->getTitle()->set(
                            __($title)
                        );
                        return $resultPage;
                    } else {
                        return $this->resultRedirectFactory->create()->setPath(
                            '*/admin_account/login',
                            ['_secure' => $this->getRequest()->isSecure()]
                        );
                    }  
                } else {
                    return $this->resultRedirectFactory->create()->setPath(
                        '*/admin_account/login',
                        ['_secure' => $this->getRequest()->isSecure()]
                    );
                }                   
            } else {
                return $this->resultRedirectFactory->create()->setPath(
                    '*/admin_account/login',
                    ['_secure' => $this->getRequest()->isSecure()]
                );
            }
        } else {
            return $this->resultRedirectFactory->create()->setPath(
                '*/admin_account/login',
                ['_secure' => $this->getRequest()->isSecure()]
            );
        }
    }
}
