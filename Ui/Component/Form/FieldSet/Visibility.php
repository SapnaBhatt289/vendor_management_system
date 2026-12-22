<?php

namespace Loom\VMS\Ui\Component\Form\FieldSet;

use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\ComponentVisibilityInterface;
use Magento\Ui\Component\Form\Fieldset;
use Magento\Backend\Model\Auth\Session;
use Loom\VMS\Helper\StoreConfig;

/**
 * Class Fieldset
 * @package Custom\Custom\Ui\Component\Form
 */
class Visibility extends Fieldset implements ComponentVisibilityInterface
{
    protected $helper;
    protected $authSession;

    /**
     * CustomFieldset constructor.
     * @param ContextInterface $context
     * @param array $components
     * @param array $data
     */
    public function __construct(
        ContextInterface $context,
        StoreConfig $helper,
        Session $authSession,
        array $components = [],
        array $data = []
    ) {
        $this->helper = $helper;
        $this->authSession = $authSession;
        parent::__construct($context, $components, $data);
    }

    /**
     * @return bool
     */
    public function isComponentVisible(): bool
    {
        $currentAdminUser = $this->authSession->getUser();
        $userId = $currentAdminUser->getUserId();
        $allowedUserId = $this->helper->getAdminUserIdForVMS();
        $userIdArr = explode(',', $allowedUserId ? $allowedUserId : '');
        if(in_array($userId, $userIdArr)){
            return true;
        }
        return false;
    }
}