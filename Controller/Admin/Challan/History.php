<?php

namespace Loom\VMS\Controller\Admin\Challan;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\RequestInterface;
use Loom\VMS\Helper\StoreConfig;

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
   
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        StoreConfig $helper
    ) {       
        $this->_resultPageFactory = $resultPageFactory;
        $this->helper = $helper;
        parent::__construct($context);
    }

    /**
     * Check customer authentication.
     *
     * @param RequestInterface $request
     *
     * @return \Magento\Framework\App\ResponseInterface
     */
    // public function dispatch(RequestInterface $request)
    // {
    //     $loginUrl = $this->customerUrl->getLoginUrl();

    //     if (!$this->_customerSession->authenticate($loginUrl)) {
    //         $this->_actionFlag->set('', self::FLAG_NO_DISPATCH, true);
    //     }

    //     return parent::dispatch($request);
    // }

    /**
     * Seller's order history page.
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $isAdmin = $this->helper->isAdminLoggedIn();
        if ($isAdmin == 1) {
            // $adminId = $this->helper->getAdminIdFromCookie();
            if($isAdmin){
                $title = 'Vendor Challan History';              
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
    }
}
