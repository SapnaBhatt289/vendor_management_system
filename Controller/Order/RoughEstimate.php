<?php

namespace Loom\VMS\Controller\Order;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\RoughtEstimateRepository;
use Loom\VMS\Model\Repository\VendorCartRepository;
use Loom\VMS\Model\RoughEstimateItemFactory;
use Loom\VMS\Model\RoughEstimateHistoryFactory;
use Loom\VMS\Helper\StoreConfig;

class RoughEstimate extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var RoughtEstimateRepository
     */
    protected $estimateRepo;

    /**
     * @var VendorCartRepository
     */
    protected $cartRepository;

     /**
     * @var StoreConfig
     */
    protected $helper;

    /**
     * @var RoughEstimateItemFactory
     */
    protected $reItem;

    /**
     * @var RoughEstimateHistoryFactory
     */
    protected $historyFactory;


    public function __construct(
        Context $context,
        Logger $logger,
        RoughtEstimateRepository $estimateRepo,
        VendorCartRepository $cartRepository,
        StoreConfig $helper,
        RoughEstimateItemFactory $reItem,
        RoughEstimateHistoryFactory $historyFactory
    ) {
        $this->logger = $logger;
        $this->estimateRepo = $estimateRepo;
        $this->cartRepository = $cartRepository;
        $this->helper = $helper;
        $this->reItem = $reItem;
        $this->historyFactory = $historyFactory;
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
            $vendorId = $params['vendor_id'];
            $status = $params['status'];
            $userId = $params['user_id'];
            $state = $params['state'];
            $vendorName = $params['vendor_name'];
            $itemCount = 0;
            //  validate cart item if they are refunded or not
            $param['user_id'] = $userId;
            $reDate = date("dmY", strtotime('+330 minutes'));
            $reTime = date("His", strtotime('+330 minutes'));
            $reNumber = 'RE/'.$vendorName.'/'.$reDate.'/'.$reTime;

            $parentArr = $itemsArr = [];
            $cartItem = $this->cartRepository->getCartItemCollection($vendorId, $param);
            $refundedItems = [];
            $itemId = [];
            foreach($cartItem as $cart){
                if($cart->getAllotStatus() == 3) {
                    $refundedItems[] = $cart->getItemId();
                }
                $itemId[] = $cart->getItemId();
            }
            if(empty($refundedItems)){      
                $params['item_count'] = count($itemId);    
                $challanParam = [
                    'post_param' => $params,
                    're_number' => $reNumber,
                    'cart_item' => $cartItem,
                    'rough_estimate' => true
                ];    
                if($state == 'DL'){
                    [$parentArr, $itemsArr] = $this->helper->calculateSgstCgst($challanParam);
                } else if($state != 'DL') {
                    [$parentArr, $itemsArr] = $this->helper->calculateIgst($challanParam);
                } else {
                    $result =  [
                        'error' => true,
                        'msg' => 'Vendor State not found. Please contact to admin.'
                    ];
                }
               
                if($parentArr){
                     // save data for RE click history
                     $this->saveRoughEstimateHistory($itemId, $vendorId, $reNumber);

                    //  save data for rough estimate repo
                    $estimateColl = $this->estimateRepo->getByVendorId($vendorId, $userId);
                    if($estimateColl->getFirstItem()->getId()){
                        $parentId = $estimateColl->getFirstItem()->getId();
                        foreach($estimateColl as $coll){
                            $coll->addData($parentArr);
                            $coll->save();  
                        }                         
                    } else {
                        $emptyModel = $this->estimateRepo->getEmptyModel();
                        $emptyModel->setData($parentArr);
                        $emptyModel->save();
                        $parentId = $emptyModel->getId();
                    }     
                    if($parentId){
                        foreach($itemsArr as $item){
                            $item['re_id'] = $parentId;
                            $reItemEmptyModel = $this->reItem->create();
                            $reItemEmptyModel->setData($item);
                            $reItemEmptyModel->save();
                        }
                    }
                    $result =  [
                        'success' => true,
                        'msg' => 'Rough Estimate has been generated.',
                        're_id' => $parentId
                    ];
                }
              
            } else {
                $result =  [
                    'error' => true,
                    'msg' => 'Following item(s) are not eligible for Challan, please remove them from cart to proceed.',
                    'refunded_item' => implode(',',$refundedItems)
                ];
            }
        } catch (\Exception $e) {
            $this->logger->info('rough estimate => '. $e->getMessage());
            $result =  [
                'error' => true,
                'msg' => $e->getMessage()
            ];
        }
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($result);
        return $resultJson;
    }

       /**
     * save rough estimate history function
     *
     * @param array $cartItem
     * @return void
     */
    protected function saveRoughEstimateHistory($itemId, $vendorId, $reNumber)
    {
        $historyModel = $this->historyFactory->create();
        $historyModel->setVendorId($vendorId);
        $historyModel->setReNumber($reNumber);
        $historyModel->setItemId(serialize($itemId));
        $historyModel->save();
    }
}
