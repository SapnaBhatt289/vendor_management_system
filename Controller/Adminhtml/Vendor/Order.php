<?php

namespace Loom\VMS\Controller\Adminhtml\Vendor;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Loom\VMS\Model\Repository\VendorRepository;

class Order extends Action
{
    public const ADMIN_RESOURCE = "Loom_VMS::all_vendor";

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var \Magento\Backend\Model\View\Result\ForwardFactory
     */
    protected $resultForwardFactory;

    /**
     * @var VendorRepository
     */
    protected $vendorRepo;

    /**
     * initialization
     *
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param \Magento\Backend\Model\View\Result\ForwardFactory $resultForwardFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        VendorRepository $vendorRepo
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->vendorRepo = $vendorRepo;
    }

    /**
     * Execute the action
     *
     * @return PageFactory
     */
    public function execute()
    {
        $vendorId = $this->getRequest()->getParam('v_id');
        $vendorModel = $this->vendorRepo->getById($vendorId);
        $title = 'Vendor Order';
        if($vendorModel){
            $vendorName = $vendorModel->getVendorName();
            $title = $vendorName.' - Order History';
        } 
        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->set(__($title));
        return $resultPage;
    }
}
