<?php

namespace Loom\VMS\Controller\Order;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\RequestInterface;
use Loom\VMS\Helper\StoreConfig;

/**
 * Webkul Marketplace Order History Controller.
 */
class Reprint extends Action
{
   /**
     * @var PageFactory
     */
    protected $_resultPageFactory;

    /**
     * @var StoreConfig
     */
    protected $helper;
   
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
        $isPartner = $this->helper->isUserLoggedIn();
        if ($isPartner == 1) {
            /** @var \Magento\Framework\View\Result\Page $resultPage */
            $resultPage = $this->_resultPageFactory->create();          
            $resultPage->addHandle('vms_layout2_reprint_challan');            
            $resultPage->getConfig()->getTitle()->set(
                __('Delivery Challan')
            );
            return $resultPage;
        } else {
            return $this->resultRedirectFactory->create()->setPath(
                '*/account/login',
                ['_secure' => $this->getRequest()->isSecure()]
            );
        }
    }
}
