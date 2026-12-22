<?php

namespace Loom\VMS\Controller\Order;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\RequestInterface;
use Loom\VMS\Model\Session;

/**
 * Webkul Marketplace Order History Controller.
 */
class BagItem extends Action
{
   /**
     * @var PageFactory
     */
    protected $_resultPageFactory;

    /**
     * @var Session
     */
    protected $vmsSession;

   
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        Session $vmsSession,
    ) {
        $this->vmsSession = $vmsSession;
        $this->_resultPageFactory = $resultPageFactory;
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
        $isPartner = $this->vmsSession->isLoggedIn();
        if ($isPartner == 1) {
            /** @var \Magento\Framework\View\Result\Page $resultPage */
            $resultPage = $this->_resultPageFactory->create();          
            $resultPage->addHandle('vms_layout2_order_bagitem');            
            $resultPage->getConfig()->getTitle()->set(
                __('Loom Seller Cart')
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
