<?php

namespace Loom\VMS\Controller\Order;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\DeliveryChallanItemFactory;
use Loom\VMS\Model\Repository\DeliveryChallanRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;
use Loom\VMS\Model\ImageUploader;
use Loom\VMS\Model\ResourceModel\RoughEstimateItem\CollectionFactory;
use Loom\VMS\Model\Repository\VendorCartRepository;

class SaveDeliveryChallan extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var DeliveryChallanRepository
     */
    protected $deliveryChallanRepo;

    /**
     * @var ImageUploader
     */
    protected $imgUploader;

    /**
     * @var CollectionFactory
     */
    protected $itemhistoryFactory;

     /**
     * @var DeliveryChallanItemFactory
     */
    protected $dcItemFactory;

    /**
     * @var SalesOrderItemRepository
     */
    protected $itemRepo;

    /**
     * @var VendorCartRepository
     */
    protected $cartRepository;

    public function __construct(
        Context $context,
        Logger $logger,
        DeliveryChallanRepository $deliveryChallanRepo,
        ImageUploader $imgUploader,
        CollectionFactory $itemhistoryFactory,
        DeliveryChallanItemFactory $dcItemFactory,
        SalesOrderItemRepository $itemRepo,
        VendorCartRepository $cartRepository
    ) {
        $this->logger = $logger;
        $this->deliveryChallanRepo = $deliveryChallanRepo;
        $this->imgUploader = $imgUploader;
        $this->itemhistoryFactory = $itemhistoryFactory;
        $this->dcItemFactory = $dcItemFactory;
        $this->itemRepo = $itemRepo;
        $this->cartRepository = $cartRepository;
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
            $params = $_POST;
            $vendorId = $params['vendor_id'] ?? null;
            $totalInvoiceAmt = $params['total_invoice_amt'] ?? 0;
            $totalGstAmt = $params['total_gst_amt'] ?? 0;
            $totalTaxableAmt = $params['total_taxable_amt'] ?? 0;
            $dcNumber = $params['dc_number'] ?? null;
            $itemCount = $params['item_count'];
            $invoiceNumber = $params['invoice_number'];
            
            $fileName = '';
            // Handle file upload from $_FILES
            if (!empty($_FILES['invoice_img']['name'])) {
                $invoiceImg = $_FILES['invoice_img'];
                $uploadResult = $this->imgUploader->saveFileToDir('invoice_img');
                $fileName = $uploadResult['file'];
            } 
            
            //  before creating DC check if item refunded or shipped
            $param['user_id'] = $params['user_id'];
            $cartItem = $this->cartRepository->getCartItemCollection($vendorId, $param);
            $refundedItems = [];
            foreach($cartItem as $cart){
                if($cart->getAllotStatus() == 3) {
                    $refundedItems[] = $cart->getItemId();
                }
            }

            // Save delivery challan
            if(empty($refundedItems)){
                $emptyModel = $this->deliveryChallanRepo->getEmptyModel();
                $emptyModel->setVendorId($vendorId);
                $emptyModel->setDcNumber($dcNumber);
                $emptyModel->setInvoiceNumber($invoiceNumber);
                $emptyModel->setTotalTaxableAmt($totalTaxableAmt);
                $emptyModel->setTotalGstAmt($totalGstAmt);
                $emptyModel->setTotalInvoiceAmt($totalInvoiceAmt);
                $emptyModel->setInvoiceImage($fileName);
                $emptyModel->setItemCount($itemCount);
                $emptyModel->save();

                // save item data
                $parentId = $emptyModel->getId();
                $reId = $params['re_id'];
                $reItemColl = $this->itemhistoryFactory->create()->addFieldToFilter('re_id', $reId);
                foreach($reItemColl as $item){
                    $insert = [
                        'dc_id' => $parentId,
                        'item_id' => $item->getItemId(),
                        'item_name' => $item->getItemName(),
                        'sku' => $item->getSku(),
                        'size' => $item->getSize(),
                        'hsn_code' => $item->getHsnCode(),
                        'qty_ordered' => $item->getQtyOrdered(),
                        'cost_to_loom' => $item->getCostToLoom(),
                        'taxable_amt' => $item->getTaxableAmt(),
                        'cgst_rate' => $item->getCgstRate(),
                        'cgst_amt' => $item->getCgstAmt(),
                        'sgst_rate' => $item->getSgstRate(),
                        'sgst_amt' => $item->getSgstAmt(),
                        'igst_rate' => $item->getIgstRate(),
                        'igst_amt' => $item->getIgstAmt(),
                        'invoice_amt' => $item->getInvoiceAmt()
                    ];

                    $model = $this->dcItemFactory->create();
                    $model->setData($insert);
                    $model->save();

                    //update loom_sales_order_item for dc created
                    $itemColl = $this->itemRepo->getByItemId($item->getItemId())->getFirstItem();                   
                    if($itemColl->getAllotStatus() != 3){

                        // check item is ontime or delayed
                        $dueDate = $item->getDispatchedDate();
                        $todayDate = date('Y-m-d');
                        $dueDateTime = new \DateTime($dueDate ?? '');
                        $todayDateTime = new \DateTime($todayDate);
                        $interval = $todayDateTime->diff($dueDateTime)->days * ($todayDateTime <= $dueDateTime ? 1 : -1);
                        $status = ($interval >= 0) ? '1' : '0';

                        $itemColl->setMoveToBag(0);
                        $itemColl->setAllotStatus(1);
                        $itemColl->setOntimeStatus($status);
                        $itemColl->save();
                    }
                }
                $this->removeCartItem($vendorId, $params['user_id']);
                $result = [
                    'parent_id' => $emptyModel->getId(),
                    'success' => true,
                    'msg' => 'Delivery Challan has been generated.'
                ];
            } else {
                $result =  [
                    'error' => true,
                    'msg' => 'Following item(s) are not eligible for Challan, please remove them from cart to proceed.',
                    'refunded_item' => implode(',',$refundedItems)
                ];
            }          
        } catch (\Exception $e) {
            $this->logger->info('save deliveryChallan => ' . $e->getMessage());
            $result = [
                'error' => true,
                'msg' => $e->getMessage()
            ];
        }
    
        return $this->resultFactory->create(ResultFactory::TYPE_JSON)->setData($result);
    }
    

    /**
     * Remove cart items function
     *
     * @param int $vendorId
     * @return void
     */
    protected function removeCartItem($vendorId, $userId)
    {
        $param['user_id'] = $userId;
        $cartItem = $this->cartRepository->getCartItemCollection($vendorId, $param);
        $cartItem->walk('delete');
    }

}
