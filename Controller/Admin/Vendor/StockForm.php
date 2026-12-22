<?php

namespace Loom\VMS\Controller\Admin\Vendor;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\RequestInterface;
use Loom\VMS\Helper\StoreConfig;

class StockForm extends Action
{
    /**
     * @var \Loom\VMS\Model\Session
     */
    protected $_userSession;

    /**
     * @var PageFactory
     */
    protected $_resultPageFactory;

    protected $helper;

    /**
     * @param Context                         $context
     * @param PageFactory                     $resultPageFactory
     * @param \Magento\Customer\Model\Session $userSession
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        // \Loom\VMS\Model\Session $userSession,
        StoreConfig $helper
    ) {
        $this->_resultPageFactory = $resultPageFactory;
        // $this->_userSession = $userSession;
        $this->helper = $helper;
        parent::__construct($context);
    }

    /**
     * Seller Dashboard page.
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $isAdmin = $this->helper->isAdminLoggedIn();
        if ($isAdmin == 1) {
            // $adminId = $this->helper->getAdminIdFromCookie();
            if($isAdmin){
                $title = 'Manual Stock Entry';              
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
