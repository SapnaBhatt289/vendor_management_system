<?php

namespace Loom\VMS\Block\Account;

use Loom\VMS\Helper\StoreConfig as Helper;
use Loom\VMS\Model\Repository\VendorCartRepository as CartRepository;

/**
 * Marketplace Navigation link
 *
 */
class Navigation extends \Magento\Framework\View\Element\Html\Link
{
    /**
     * @var Helper
     */
    public $helper;

    protected $cartRepository;
   
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        CartRepository $cartRepository,
        Helper $helper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->cartRepository = $cartRepository;
        $this->helper = $helper;
    }
    /**
     * [getCurrentUrl Give the current url of recently viewed page]
     * @return string
     */
    public function getCurrentUrl()
    {
        return $this->_urlBuilder->getCurrentUrl();
    }


     /**
     * Count total cart item notifications.
     * @return int
     */
    public function getitemNotificationCount()
    {
        $vendorId = $this->helper->getVendorIdFromCookie(); 
        if(!$vendorId){
            return false;
        }
        $userId = $this->helper->getUserId();
        $param['user_id'] = $userId;
        $count = $this->cartRepository->getitemNotificationCount($vendorId, $param);
        return $count;
    }
    
}
