<?php
namespace Loom\VMS\Controller\Order;

use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class PrintDeliveryChallan extends \Magento\Framework\App\Action\Action
{
    /**
     * @var PageFactory
     */
    protected $_resultPageFactory;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
    ) {       
        $this->_resultPageFactory = $resultPageFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('vendor_id');
        if ($id) {
                $resultPage = $this->_resultPageFactory->create();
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
