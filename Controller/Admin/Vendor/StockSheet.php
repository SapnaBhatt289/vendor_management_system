<?php

namespace Loom\VMS\Controller\Admin\Vendor;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\RequestInterface;
use Loom\VMS\Helper\StoreConfig;
use Loom\VMS\Model\Repository\VendorRepository;

class StockSheet extends Action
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
   
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        StoreConfig $helper,
        VendorRepository $vendorRepo
    ) {       
        $this->_resultPageFactory = $resultPageFactory;
        $this->helper = $helper;
        $this->vendorRepo = $vendorRepo;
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
                        $vendorName = $vendorModel->getVendorName();
                        $title = $vendorName.' - Stock Sheet';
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
