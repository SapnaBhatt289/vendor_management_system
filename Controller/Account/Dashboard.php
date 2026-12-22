<?php

namespace Loom\VMS\Controller\Account;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\RequestInterface;
use Loom\VMS\Model\Session;

/**
 * Webkul Marketplace Account Dashboard Controller.
 */
class Dashboard extends Action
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
     * Seller Dashboard page.
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $isPartner = $this->vmsSession->isLoggedIn();
        if ($isPartner == 1) {
            /** @var \Magento\Framework\View\Result\Page $resultPage */
            $resultPage = $this->_resultPageFactory->create();
            // if ($helper->getIsSeparatePanel()) {
                $resultPage->addHandle('vms_layout2_account_dashboard');
            // }
            $resultPage->getConfig()->getTitle()->set(__('Loom Vendor Dashboard'));

            return $resultPage;
        } else {
            return $this->resultRedirectFactory->create()->setPath(
                '*/*/login',
                ['_secure' => $this->getRequest()->isSecure()]
            );
        }
    }
}
