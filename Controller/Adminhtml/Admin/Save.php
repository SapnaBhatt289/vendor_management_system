<?php
namespace Loom\VMS\Controller\Adminhtml\Admin;

use Magento\Backend\App\Action\Context;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\VendorManagerFactory;
use Loom\VMS\Model\ResourceModel\VendorManager\CollectionFactory;

class Save extends \Magento\Backend\App\Action
{
    const ADMIN_RESOURCE = 'Loom_VMS::vendor_manager';

    protected $logger;
    protected $vendorMangerFactory;
    protected $adminUserCollFactory;

    public function __construct(
        Context $context,
        Logger $logger,
        VendorManagerFactory $vendorMangerFactory,
        CollectionFactory $adminUserCollFactory
    ){
        $this->logger = $logger;
        $this->vendorMangerFactory = $vendorMangerFactory;
        $this->adminUserCollFactory = $adminUserCollFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $params = $this->getRequest()->getParams();
        $id = 0;
        try{
            if($params){
                $generalDetails = $params['genera_details'];
                if(isset($generalDetails['entity_id'])){
                    $id = $generalDetails['entity_id'];
                }
                // validate phone number
                $phoneNumber = trim($generalDetails['phone_number']);
                $error = false;
                $adminUser = $this->adminUserCollFactory->create()->addFieldToFilter('phone_number', $phoneNumber)->getFirstItem();
                if($adminUser->getId()){
                    $message = __('Admin with phone number %1 already exist.', $phoneNumber);
                    $this->messageManager->addError($message);
                    $error = true;
                }
                if(!$error){
                    if($id){
                        $vendorManager = $this->vendorMangerFactory->create()->load($id);
                        $this->saveData($vendorManager, $generalDetails);
                        $this->messageManager->addSuccess(__('Data updated successfully.'));
                    } else {
                        $model = $this->vendorMangerFactory->create();
                        $this->saveData($model, $generalDetails);
                        $this->messageManager->addSuccess(__('Data saved successfully.'));
                    }
                }                
            }
        } catch(\Exception $e){
            $this->logger->info('save vendor manager => '. $e->getMessage());
            $this->messageManager->addError($e->getMessage());
        }   
        if($id){
            return $resultRedirect->setPath(
                '*/*/edit',
                [
                    'id' => $id,
                    '_secure' => $this->getRequest()->isSecure(),
                ]
            );
        }
        return $resultRedirect->setPath('*/*/');   
    }

    /**
     * Insert Data in table function
     *
     * @param \Loom\VMS\Model\VendorManager $model
     * @param array $generalDetails
     * @return void
     */
    protected function saveData($model, $generalDetails)
    {
        $userName = trim($generalDetails['user_name']);
        $phoneNumber = trim($generalDetails['phone_number']);
        $userEmail = trim($generalDetails['user_email']);
        $model->setUserName($userName);
        $model->setPhoneNumber($phoneNumber);
        $model->setUserEmail($userEmail);
        $model->save();
    }
}

