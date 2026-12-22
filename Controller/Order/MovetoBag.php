<?php

namespace Loom\VMS\Controller\Order;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ObjectManager;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\SalesOrderItemRepository as LoomItemRepo;
use Loom\VMS\Model\Repository\VendorCartRepository;
use Loom\VMS\Model\Repository\RoughtEstimateRepository;
use Loom\VMS\Model\ResourceModel\RoughEstimateItem\CollectionFactory;

class MovetoBag extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var LoomItemRepo
     */
    protected $itemRepo;

    /**
     * @var VendorRepository
     */
    protected $vendorRepo;

     /**
     * @var VendorCartRepository
     */
    protected $vendorCartRepo;

    /**
     * @var RoughtEstimateRepository
     */
    protected $estimateRepo;

    /**
     * @var CollectionFactory
     */
    protected $itemhistoryFactory;

    public function __construct(
        Context $context,
        Logger $logger,
        LoomItemRepo $itemRepo,
        VendorCartRepository $vendorCartRepo,
        RoughtEstimateRepository $estimateRepo,
        CollectionFactory $itemhistoryFactory
    ) {
        $this->logger = $logger;
        $this->itemRepo = $itemRepo;
        $this->vendorCartRepo = $vendorCartRepo;
        $this->estimateRepo = $estimateRepo;
        $this->itemhistoryFactory = $itemhistoryFactory;
        parent::__construct($context);
    }
    
    /**
     * Make Store and select Store
     *
     * @return json data
     */
    public function execute()
    {
        try {
            $params = $this->getRequest()->getParams(); 
            $data = $params['data'];
            $id = $data['id'];
            $vendorId = $data['vendor_id'];
            $userId = $data['use_id'];
            $msg = "";
            $count = 0;
            $itemColl = $this->itemRepo->getById($id);
            if($itemColl->getId()){
                if($data['action_type'] == 'add-to-cart') {
                    $itemColl->setMoveToBag(1)->save();
                    //  move item to cart table loom_vms_vendor_cart
                    $cartModel = $this->vendorCartRepo->getEmptyModel();
                    $cartModel->setParentId($id);
                    $cartModel->setVendorId($vendorId);
                    $cartModel->setUserId($userId);
                    $cartModel->save();
                    $msg = 'Item added in the cart.';
                } else if($data['action_type'] == 'remove-from-cart') {
                    $itemColl->setMoveToBag(0)->save();
                    // remove item from cart loom_vms_vendor_cart
                    $cartColl = $this->vendorCartRepo->getList()->addFieldToFilter('parent_id', $id)->addFieldToFilter('user_id', $userId);
                    $cartColl->walk('delete');
                    $msg = 'Item removed from the cart.';
                } 
                $estimateColl = $this->estimateRepo->getByVendorId($vendorId, $userId)->getFirstItem();
                if($estimateColl->getId()){
                    $estimateColl->setStatus(0);
                    $estimateColl->setReNumber(null);
                    $estimateColl->setTotalTaxableAmt(0);
                    $estimateColl->setTotalGstAmt(0);
                    $estimateColl->setTotalInvoiceAmt(0);
                    $estimateColl->save();

                    $reItemColl = $this->itemhistoryFactory->create()->addFieldToFilter('re_id', $estimateColl->getId());
                    $reItemColl->walk('delete');
                }
             
                $param['user_id'] = $userId;
                $count = $this->vendorCartRepo->getitemNotificationCount($vendorId, $param);  
                $result = [
                    'success' => true,
                    'msg' => $msg,
                    'count' => $count
                ];
            }      
        } catch (\Exception $e) {
            $this->logger->info('validate number4 => '. $e->getMessage());
            $result =  [
                'error' => true,
                'msg' => $e->getMessage()
            ];
        }
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($result);
        return $resultJson;
    }
}
