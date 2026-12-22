<?php

namespace Loom\VMS\Controller\Adminhtml\Admin;

class Edit extends \Magento\Backend\App\Action
{
    const ADMIN_RESOURCE = 'Loom_VMS::vendor_manager';
    /**
     * @var \Magento\Framework\View\Result\PageFactory
     */
    protected $resultPageFactory;

    /**
     * Core registry
     *
     * @var \Magento\Framework\Registry
     */
    protected $_coreRegistry;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
     * @param \Magento\Framework\Registry $coreRegistry
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory,
        \Magento\Framework\Registry $coreRegistry
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->_coreRegistry = $coreRegistry;
        parent::__construct($context);
    }

    /**
     * Edit action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        // 1. Get ID and create model
        $id = $this->getRequest()->getParam('id');
        $model = $this->_objectManager->create('Loom\VMS\Model\VendorManager');

        // 2. Initial checking
        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addError(__('This Admin no longer exists.'));
                /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }

        $this->_coreRegistry->register('vendor', $model);

        // 5. Build edit form
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu(
            'Loom_VMS::vendor_manager'
        )->addBreadcrumb(
            __('Vendor Manager'), __('Vendor Manager')
        )->addBreadcrumb(
            __('All Vendor Manager'), __('All Vendor Manager')
        )->addBreadcrumb(
            $id ? __('Edit Vendor Manager') : __('New Vendor Manager'),
            $id ? __('Edit Vendor Manager') : __('New Vendor Manager')
        );
        $resultPage->getConfig()->getTitle()->prepend($model->getId() ? $model->getUserName() : __('New Vendor Manager'));
        return $resultPage;
    }
}
