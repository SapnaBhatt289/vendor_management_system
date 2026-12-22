<?php

namespace Loom\VMS\Controller\Order;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\RequestInterface;
use Loom\VMS\Helper\StoreConfig;
use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;

/**
 * Webkul Marketplace Order History Controller.
 */
class History extends Action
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
        $isPartner = $this->helper->isUserLoggedIn();
        if ($isPartner == 1) {
            $vendorId = $this->helper->getVendorIdFromCookie();
            if($vendorId){
                $vendorModel = $this->vendorRepo->getById($vendorId);
                if($vendorModel){

                    // update item ontime_status for allot_status 0 & 1
                    $ontimeUpdatedAt = $vendorModel->getOntimeUpdatedAt(); 
                    $todayDate = date('Y-m-d');
                    if(strtotime($todayDate) != strtotime($ontimeUpdatedAt ?? '')){
                        $this->salesItemRepo->UpdateOntimeStatus($vendorId);
                        $vendorModel->setOntimeUpdatedAt($todayDate)->save();
                    }

                    $vendorName = $vendorModel->getVendorName();
                    $title = $vendorName.' - Order History';
                    $resultPage = $this->_resultPageFactory->create();          
                    $resultPage->addHandle('vms_layout2_order_history');            
                    $resultPage->getConfig()->getTitle()->set(
                        __($title)
                    );
                    return $resultPage;
                } else {
                    return $this->resultRedirectFactory->create()->setPath(
                        '*/account/login',
                        ['_secure' => $this->getRequest()->isSecure()]
                    );
                }  
            } else {
                return $this->resultRedirectFactory->create()->setPath(
                    '*/account/login',
                    ['_secure' => $this->getRequest()->isSecure()]
                );
            }                   
        } else {
            return $this->resultRedirectFactory->create()->setPath(
                '*/account/login',
                ['_secure' => $this->getRequest()->isSecure()]
            );
        }
    }
}
