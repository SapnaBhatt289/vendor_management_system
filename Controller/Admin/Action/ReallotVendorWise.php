<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Loom\VMS\Helper\ReallotItem as HelperReallotItem;
use Magento\Framework\Controller\ResultFactory;

class ReallotVendorWise extends \Magento\Framework\App\Action\Action
{

    /**
     * @var HelperReallotItem
     */
    protected $helper;

    public function __construct(
        Context $context,
        HelperReallotItem $helper
    ){
        $this->helper = $helper;
        parent::__construct($context);
    }

    public function execute()
    {
        $params = $this->getRequest()->getParams(); 
        $vendorId = $params['vendor_id'];
        $result = $this->helper->reallotItems($vendorId);
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($result);
        return $resultJson;
    }
}