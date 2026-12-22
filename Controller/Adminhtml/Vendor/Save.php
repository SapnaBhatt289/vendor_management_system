<?php
namespace Loom\VMS\Controller\Adminhtml\Vendor;

use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Eav\Api\AttributeOptionManagementInterface;
use Magento\Eav\Api\Data\AttributeOptionInterfaceFactory;
use Magento\Eav\Api\Data\AttributeOptionLabelInterfaceFactory;
use Magento\Eav\Api\AttributeRepositoryInterface;
use Magento\Catalog\Model\Product;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Model\Repository\VendorLoginRepository;
use Loom\VMS\Model\Repository\CommissionRepository;
use Loom\VMS\Helper\StoreConfig;

class Save extends \Magento\Backend\App\Action
{
    const ADMIN_RESOURCE = 'Loom_VMS::all_vendor';
    protected const ATTRIBUTE_CODE = 'manufacturer';

    protected $logger;
    protected $resultFactory;
    protected $optionManager;
    protected $optionFactory;
    protected $optionLabelFactory;
    protected $attributeRepository;
    protected $vendorCollFactory;
    protected $vendorRepository;
    protected $storeConfig;
    protected $loginRepository;
    protected $vendorCommissionRepo;

    public function __construct(
        Context $context,
        ResultFactory $resultFactory,
        AttributeOptionManagementInterface $optionManager = null, 
        AttributeOptionInterfaceFactory $optionFactory = null,
        AttributeOptionLabelInterfaceFactory $optionLabelFactory = null,
        AttributeRepositoryInterface $attributeRepository = null,
        VendorRepository $vendorRepository = null,
        StoreConfig $storeConfig = null,
        VendorLoginRepository $loginRepository = null,
        CommissionRepository $vendorCommissionRepo = null,
        Logger $logger
    ) {
        $this->resultFactory = $resultFactory;
        $this->optionManager = $optionManager ?? ObjectManager::getInstance()->get(AttributeOptionManagementInterface::class);
        $this->optionFactory = $optionFactory?? ObjectManager::getInstance()->get(AttributeOptionInterfaceFactory::class);
        $this->optionLabelFactory = $optionLabelFactory?? ObjectManager::getInstance()->get(AttributeOptionLabelInterfaceFactory::class);
        $this->attributeRepository = $attributeRepository?? ObjectManager::getInstance()->get(AttributeRepositoryInterface::class);
        $this->vendorRepository = $vendorRepository ?? ObjectManager::getInstance()->get(VendorRepository::class);
        $this->storeConfig = $storeConfig ?? ObjectManager::getInstance()->get(StoreConfig::class);
        $this->loginRepository = $loginRepository ?? ObjectManager::getInstance()->get(VendorLoginRepository::class);
        $this->vendorCommissionRepo = $vendorCommissionRepo ?? ObjectManager::getInstance()->get(CommissionRepository::class);
        $this->logger = $logger;
        parent::__construct($context);
    }

    public function execute()
    {
        try{
            $resultRedirect = $this->resultRedirectFactory->create();
            $params = $this->getRequest()->getParams(); $this->logger->info(print_r($params, true));
            $parentId = 0;
            if ($params) {
                $phoneNumberArr = $params['phones'] ?? []; 
                $commissionArr = $params['commission'] ?? '';
                $generalDetails = $params['store_general_details'];
                $accountDetails = $params['account_details_field'];
                $reallotment = $params['schedule_realloment']['reallotment_status'] ?? '';
                $reallotmentStatus = '';
                if($reallotment){
                    $reallotmentStatus = implode(',', $reallotment);
                }

                $params['phone_number'] = $generalDetails['phone_number'];
                $params['email'] = $generalDetails['email'];

                $manufacturer = $generalDetails['vendor_name'];
                if(isset($generalDetails['entity_id'])){
                    // update data in loom_vms_vendor
                    $parentId = $generalDetails['entity_id'];
                    $vendor = $this->vendorRepository->getById($parentId);
                    if($vendor->getId()){
                        $updateData = [
                            'vendor_name' => $manufacturer,
                            'gst_status' => $generalDetails['gst_status'],
                            'gst_number' => $generalDetails['gst_number'] ?? '',
                            'email' => $generalDetails['email'],
                            'phone_number' => $generalDetails['phone_number'],    
                            'billing_address' => $generalDetails['billing_address'],
                            'state' => $generalDetails['state'],
                            'billing_name' => $generalDetails['billing_name'],
                            'shipping_address' => $generalDetails['shipping_address'],
                            'reallotment_status' => $reallotmentStatus              
                        ];
                        $vendor->addData($updateData)->save();
                        
                        // save phone number
                        if($phoneNumberArr){
                            $loginModel = $this->loginRepository->getByParentId($parentId);
                            if($loginModel){
                                $loginModel->walk('delete');
                                $this->saveLoginDetails($phoneNumberArr, $parentId);
                            }
                        }                        
                        // update commission
                        if($commissionArr){
                            $commissionModel = $this->vendorCommissionRepo->getByParentId($parentId);
                            if($commissionModel){       
                                $commissionModel->walk('delete');                         
                                $this->saveCommission($commissionArr, $parentId);
                            }
                        }

                        // update vendor name in magento
                        if(isset($params['update_vendor_name']) && $params['update_vendor_name'] == 1){
                            $optionId = $vendor->getVendorOptionId();
                            $option = $this->optionFactory->create();
                            $option->setLabel($manufacturer);
                            $option->setValue($optionId);

                            $this->optionManager->update(
                                \Magento\Catalog\Model\Product::ENTITY,
                                self::ATTRIBUTE_CODE,
                                $optionId,
                                $option
                            );
                        }

                        $this->messageManager->addSuccess(__('Data updated successfully.'));
                    }                    
                } else {
                    // validate bank details first
                    $validBankDetails = $this->storeConfig->validateBankDetails($params);
                    if($validBankDetails['success'] == true){
                        // save attribute option
                       
                        $newOptionId = $this->saveAttributeOption($manufacturer);
                        if($newOptionId){
                            // check vendor already exist and save data in loom_vmd_vendor
                            $vendor = $this->vendorRepository->getVendorName($manufacturer);
                            if(!$vendor->getId()){
                                $insertRow = [
                                    'vendor_name' => $manufacturer,
                                    'vendor_option_id' => $newOptionId,
                                    'gst_status' => $generalDetails['gst_status'],
                                    'gst_number' => $generalDetails['gst_number'] ?? '',
                                    'email' => $generalDetails['email'],
                                    'phone_number' => $generalDetails['phone_number'],
                                    'account_name' => $accountDetails['account_name'],
                                    'account_number' => $accountDetails['account_number'],
                                    'ifsc' => $accountDetails['ifsc'],
                                    'fund_acc_id' => $validBankDetails['fund_acc_id'],
                                    'billing_address' => $generalDetails['billing_address'],
                                    'state' => $generalDetails['state'],
                                    'billing_name' => $generalDetails['billing_name'],
                                    'shipping_address' => $generalDetails['shipping_address'],
                                    'reallotment_status' => $reallotmentStatus
                                ];
                                $vendorModel = $this->vendorRepository->getEmptyModel();
                                $vendorModel->setData($insertRow)->save();
                                $parentId = $vendorModel->getId();

                                if($parentId){
                                    // save data in loom_vms_user
                                    $this->saveLoginDetails($phoneNumberArr, $parentId);

                                    // save commission data
                                    if($commissionArr){
                                        $this->saveCommission($commissionArr, $parentId);
                                    }
                                }
                            }   
                            $this->messageManager->addSuccess(__('Data saved successfully.'));
                        }
                    } else {
                        $this->messageManager->addError(__($validBankDetails['message']));
                    } 
                }
                          
               
            }
        }catch(\Exception $e){
            $this->logger->info('save vendor => '. $e->getMessage());
            $this->messageManager->addError($e->getMessage());
        }   
        if($parentId){
            return $resultRedirect->setPath(
                '*/*/edit',
                [
                    'id' => $parentId,
                    '_secure' => $this->getRequest()->isSecure(),
                ]
            );
        }
        return $resultRedirect->setPath('*/*/');   
    }

    /**
     * Save manufacturer function
     *
     * @param string $manufacturer
     * @return int
     */
    protected function saveAttributeOption($manufacturer)
    {
        $option = $this->optionFactory->create();
        $storeIds = [0, 1, 2];
        $optionLabels = [];
        foreach ($storeIds as $storeId) {
            $optionLabel = $this->optionLabelFactory->create();
            $optionLabel->setStoreId($storeId)->setLabel($manufacturer);
            $optionLabels[] = $optionLabel;
        }
        $option->setLabel($manufacturer);
        $option->setStoreLabels($optionLabels);
        $this->optionManager->add(Product::ENTITY, self::ATTRIBUTE_CODE, $option);

        //  get option id after saving the attribute option
        $attribute = $this->attributeRepository->get(Product::ENTITY, self::ATTRIBUTE_CODE);
        $options = $attribute->getOptions();
        $newOptionId = null;

        foreach ($options as $existingOption) {
            if ($existingOption->getLabel() == $manufacturer) {
                $newOptionId = $existingOption->getValue();
                break;
            }
        }
        return $newOptionId;
    }

    /**
     * Save vendor user login details function
     *
     * @param array $phoneNumberArr
     * @param int $parentId
     * @return void
     */
    protected function saveLoginDetails($phoneNumberArr, $parentId)
    {
        foreach($phoneNumberArr as $phoneNumber){
            $canEdit = 1;
            if(isset($phoneNumber['permission']) && $phoneNumber['permission'] == 1){
                $canEdit = 0;
            }
            $insertPhone = [
                'parent_id' => $parentId,
                'phone_number' => $phoneNumber['number'],
                'can_edit' => $canEdit,
            ];
            $loginModel = $this->loginRepository->getEmptyModel();
            $loginModel->setData($insertPhone)->save();
        }
    }

    /**
     * Save vendor commission function
     *
     * @param array $commissionArr
     * @param int $parentId
     * @return void
     */
    protected function saveCommission($commissionArr, $parentId)
    {
        foreach($commissionArr as $commission){
            $insertComm = [
                'parent_id' => $parentId,
                'from_date' => $commission['from'],
                'to_date' => $commission['to'],
                'commission' => $commission['rate']
            ];

            $commissionModel = $this->vendorCommissionRepo->getEmptyModel();
            $commissionModel->setData($insertComm)->save();
        }
    }
}