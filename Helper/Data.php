<?php
namespace Loom\VMS\Helper;

use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\ObjectManager;
use Magento\Sales\Model\Service\InvoiceService;
use Magento\Framework\DB\TransactionFactory;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Directory\Model\CountryFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Sales\Model\Order\ItemFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\SalesOrderRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;
use Loom\VMS\Model\Repository\VendorRepository;
use Magento\Eav\Model\Config as EavConfig;
use Loom\VMS\Model\Repository\CommissionRepository;
use Loom\CoreExtended\Model\NotesFactory;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    public const STATE_PENDING = 'pending';

    /**
     * @var ResourceConnection
     */
    public $resource;
    
    /**
     * @var Logger
     */
    public $logger;

    /**
     * @var InvoiceService
     */
    protected $invoiceService;

    /**
     * @var TransactionFactory
     */
    protected $transactionFactory;

    /**
     * @var SalesOrderRepository
     */
    protected $salesOrderRepo;

    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;

    /**
     * @var SalesOrderItemRepository
     */
    protected $salesOrderItemRepo;

    /**
     * @var CountryFactory
     */
    protected $countryFactory;

    /**
     * @var ItemFactory
     */
    protected $orderItemFactory;

    /**
     * @var VendorRepository
     */
    protected $vendorRepo;

    /**
     * @var EavConfig
     */
    protected $eavConfig;

    /**
     * @var CommissionRepository
     */
    protected $vendorCommission;

    /**
     * @var NotesFactory
     */
    protected $notesFactory;

    public function __construct(
        Context $context,
        Logger $logger = null,
        InvoiceService $invoiceService = null,
        SalesOrderRepository $salesOrderRepo = null,
        ProductRepositoryInterface $productRepository = null,
        SalesOrderItemRepository $salesOrderItemRepo = null,
        CountryFactory $countryFactory = null,
        ResourceConnection $resource = null,
        ItemFactory $orderItemFactory = null,
        VendorRepository $vendorRepo = null,
        EavConfig $eavConfig = null,
        CommissionRepository $vendorCommission = null,
        NotesFactory $notesFactory = null
    ){
        parent::__construct($context);
        $this->logger = $logger ?? ObjectManager::getInstance()->get(Logger::class);
        $this->invoiceService = $invoiceService ?? ObjectManager::getInstance()->get(InvoiceService::class);
        $this->transactionFactory = $transactionFactory ?? ObjectManager::getInstance()->get(TransactionFactory::class);
        $this->salesOrderRepo = $salesOrderRepo ?? ObjectManager::getInstance()->get(SalesOrderRepository::class);
        $this->productRepository = $productRepository ?? ObjectManager::getInstance()->get(ProductRepositoryInterface::class);
        $this->salesOrderItemRepo = $salesOrderItemRepo ?? ObjectManager::getInstance()->get(SalesOrderItemRepository::class);
        $this->countryFactory = $countryFactory ?? ObjectManager::getInstance()->get(CountryFactory::class);
        $this->resource = $resource ?? ObjectManager::getInstance()->get(ResourceConnection::class);
        $this->orderItemFactory = $orderItemFactory ?? ObjectManager::getInstance()->get(ItemFactory::class);
        $this->vendorRepo = $vendorRepo ?? ObjectManager::getInstance()->get(VendorRepository::class);
        $this->eavConfig = $eavConfig ?? ObjectManager::getInstance()->get(EavConfig::class);
        $this->vendorCommission = $vendorCommission ?? ObjectManager::getInstance()->get(CommissionRepository::class);
        $this->notesFactory = $notesFactory ?? ObjectManager::getInstance()->get(NotesFactory::class);
    }

    /**
     * Create Invoice for order function
     *
     * @param Magento\Sales\Model\Order $order
     * @return Magento\Sales\Model\Order
     */
    public function createInvoice($order)
    {
        if($order->canInvoice() && !$order->hasInvoices())
        {
            try {                    
                // $order = $this->orderRepository->get($order->getId());                 
                
                $invoice = $this->invoiceService->prepareInvoice($order);                
                
                $invoice->setRequestedCaptureCase(\Magento\Sales\Model\Order\Invoice::CAPTURE_ONLINE);
                $invoice->register();
                $invoice->getOrder()->setCustomerNoteNotify(false);
                $invoice->getOrder()->setIsInProcess(true);
                $transactionSave = $this->transactionFactory->create()->addObject($invoice)->addObject($invoice->getOrder());
                $transactionSave->save();

                if($order->getState() == self::STATE_PENDING){
                    $orderState = Order::STATE_PROCESSING;
                    $order->setState($orderState)->setStatus($orderState);
                    $order->save();
                }     
                return $order;                
            } catch (Exception $e) {
                $this->logger->info('createInvoice ==>'. $e->getMessage());
            }            
        }
    }

    /**
     * Save Loom sales order function
     *
     * @param Magento\Sales\Model\Order $order
     * @return void
     */
    public function saveSalesOrder($order, $parentOrderId = '', $parentItemId = [])
    {
        try{
            $orderId = $order->getId();
            $salesModel = $this->salesOrderRepo->getByOrderId($orderId);
            $storeId = $order->getStoreId(); 
            $orderDate = $order->getCreatedAt();    
            $incrementId = $order->getIncrementId(); 
            $vendorIncrementId = '';
            // if order is not in loom_sales_order then save the data
            if (!$salesModel->getId() && $orderId) {           
                $billingAddress = $order->getBillingAddress();
                $billingFirstName = trim($billingAddress->getFirstName());
                $billingLastName =  trim($billingAddress->getLastName());
                if(strtolower($billingFirstName) != "test" || strtolower($billingLastName) != "test"){  
                    $shippingAddress = $order->getShippingAddress();
                    $shippingFirstName = $shippingAddress ? trim($shippingAddress->getFirstName()) : '';
                    $outlet = $order->getOutlet(); //if store order
                    $dollarOrder = 0; // if influencer order
                    if(substr($billingFirstName, 0, 1) == "$" || substr($shippingFirstName, 0, 1) == "$"){
                        $dollarOrder = 1;
                    }
                    $payment = $order->getPayment();                  
                    $method = $payment->getMethodInstance();
                    if($method){
                        $paymentMethodTitle = $method->getTitle();
                        $paymentCode = $method->getCode();
                    }else{
                        $paymentMethodTitle = 'No Payment Information Required';
                        $paymentCode = 'free';
                    }  
                    $orderStatus = $order->getStatus();
                    $shippingMethod = $order->getShippingDescription();
                    $shippingCountryName = '';
                    $shippingState = '';
                    $shippingCity = '';
                    $shippingZip = '';
                    $shippingStreet = '';
                    $shippingLastName = '';
                    $telephoneShipping = '';
                    if($shippingAddress) {
                        $countryCode = $shippingAddress->getCountryId();
                        $shippingCountryName = $this->countryFactory->create()->loadByCode($countryCode)->getName();
                        $shippingState = trim($shippingAddress->getRegion() ?? ''); 
                        $shippingCity = $shippingAddress->getCity();
                        $shippingZip = $shippingAddress->getPostcode();
                        $shippingStreet = trim(implode(" ",$shippingAddress->getStreet()));     
                        $shippingLastName =  trim($shippingAddress->getLastName());
                        $telephoneShipping = trim($shippingAddress->getTelephone());
                        $telephoneShipping = substr($telephoneShipping, 0);
                        if ($telephoneShipping[0] == 0)
                        {
                            $telephoneShipping = ltrim($telephoneShipping, '0');
                        }
                        $telephoneShipping = str_replace('+91', '', $telephoneShipping);
                        $telephoneShipping = str_replace(' ', '', $telephoneShipping);                    
                    }
                    $billingCountryName = '';
                    $billingState = '';
                    $billingCity = '';
                    $billingZip = '';
                    $billingStreet = '';
                    $billingNumber = '';
                    if($billingAddress){
                        $countryCode = $billingAddress->getCountryId();
                        $billingCountryName = $this->countryFactory->create()->loadByCode($countryCode)->getName();
                        $billingState = $billingAddress->getRegion(); 
                        $billingCity = $billingAddress->getCity();
                        $billingZip = $billingAddress->getPostcode();
                        $billingStreet = implode(" ",$billingAddress->getStreet());
                        $billingNumber = trim($billingAddress->getTelephone());
                    }
                    $billingName = $billingFirstName.' '.$billingLastName;
                    $shippingName = $shippingFirstName.' '.$shippingLastName;
                    $customerLastName = $billingLastName;
                    $totalItemCount = $order->getTotalItemCount();                
                    $shippingAmount = $order->getShippingAmount();
                    $baseShippingAmt = $order->getBaseShippingAmount();
                    $discountAmount = $order->getDiscountAmount();
                    $baseDiscountAmount = $order->getBaseDiscountAmount();
                    $grandTotal = $order->getGrandTotal();
                    $baseGrandTotal = $order->getBaseGrandTotal();
                    $customerId = $order->getCustomerId();
                    $customerEmail = $order->getCustomerEmail();
                    $couponCode = $order->getCouponCode();
                    $notes = '';
                    $storeCredit = $order->getMpStoreCreditBaseDiscount();                        
                    if($storeCredit){
                        $notes = 'STORECREDIT USED';
                        $order->setOrderNotes($notes)->save();  
                    }
                    // mageworx stores the used gift card amount as a negative total
                    $giftCardAmount = abs((float)$order->getBaseMageworxGiftcardsAmount());
                    $isGiftCardUsed = 0;
                    if($giftCardAmount){
                        $isGiftCardUsed = 1;
                    }
                    $vendorIncrementId = $this->getVendorIncrementId($orderDate, $orderId);
                    $spentRewardPoints = $order->getAmSpentRewardPoints();
                    $currencyCode = $order->getOrderCurrencyCode();
                    $subtotal = $order->getSubtotal();
                    $orderBaseSubTotal = $order->getBaseSubTotal();
                    $remoteIp = $order->getRemoteIp();
                    $cashbackOffer = $order->getCashbackOffer();

                    // get gift box details (stored per gift box line item, an order can have multiple boxes)
                    $giftBoxDetails = $this->getGiftBoxDetails($order);
                    $giftBoxHasMsg = (bool)array_filter(array_column($giftBoxDetails, 'message'));

                    $insertRow = [
                        'order_id' => $orderId,
                        'status' => $orderStatus,
                        'order_date' => $orderDate,
                        'total_item_count' => $totalItemCount,
                        'billing_name' => $billingName,
                        'billing_country' => $billingCountryName,
                        'billing_state' => $billingState,
                        'billing_city' =>  $billingCity,
                        'billing_street' => $billingStreet,
                        'billing_zip' => $billingZip,
                        'billing_phone_number' => $billingNumber,
                        'shipping_name'=> $shippingName,
                        'shipping_country' => $shippingCountryName,
                        'shipping_state' => $shippingState,
                        'shipping_city' =>  $shippingCity,
                        'shipping_zip' => $shippingZip,
                        'shipping_amount' => $shippingAmount,
                        'base_shipping_amount' => $baseShippingAmt,
                        'payment_method' => $paymentMethodTitle,
                        'payment_method_code' => $paymentCode,
                        'discount_amount' => $discountAmount,
                        'base_grand_total' => round($baseGrandTotal),
                        'customer_id' => $customerId,
                        'customer_email' => $customerEmail,
                        'coupon_code' => $couponCode,
                        'store_credit' => $storeCredit,
                        'giftcard_amount' => $giftCardAmount,
                        'parent_order_id' => $parentOrderId,
                        'increment_id' => $incrementId,
                        'vendor_increment_id' => $vendorIncrementId,
                        'giftcard_used' => $isGiftCardUsed,
                        'shipping_street' => $shippingStreet,
                        'shipping_phone_number' => $telephoneShipping,
                        'customer_lastname' => $customerLastName,
                        'base_discount_amount' => round($baseDiscountAmount),
                        'grand_total' => $grandTotal,
                        'order_notes' => $notes,
                        'reward_points_spent' => $spentRewardPoints,
                        'outlet'=> $outlet,             
                        'dollar_order' => $dollarOrder,
                        'subtotal' => $subtotal,
                        'order_currency_code' => $currencyCode,
                        'base_subtotal' =>  $orderBaseSubTotal,
                        'ip_addess' => $remoteIp,
                        'store_id' => $storeId,
                        'cashback_offer' => $cashbackOffer,
                        'gift_box_details' => $giftBoxDetails ? json_encode($giftBoxDetails) : ''
                    ];                           
                    $savedOrder = $this->salesOrderRepo->save($insertRow);
    
                    // save data in loom_sales_order_item
                    $parentId = $savedOrder->getId();
                    $itemLastStatus = 'STATUS_PENDING';
                    if($order->hasInvoices()){
                        $itemLastStatus = 'STATUS_INVOICED';
                    }
                    $allItems = $order->getAllVisibleItems();

                    $hasEligibleScheme = false;

                    foreach ($allItems as $item) {
                        if ($item->getIsBuyxgetyEligible()) {
                            $hasEligibleScheme = true;
                            break;
                        }
                    }

                    $insertChildRow = [];
                    $itemWithBaseRowTotal = [];
                    $enableCheckNoteBtn = 0;
                    $addOrderNotes = [];
                    
                    foreach($allItems as $item){

                        $itemId = $item->getId();
                        $product = $item->getProduct();                        
                        $itemName = $item->getName();
                        $productOptions = $item->getProductOptions();
                        $itemQtyOrdered = $item->getQtyOrdered();
                        $childProductSku = $item->getSku();
                        $productId = $item->getProductId();
                        $itemBaseDiscountAmount = abs($item->getBaseDiscountAmount());
                        $atcCreatedAt = $item->getAtcCreatedAt();
                        $baseTaxAmount = $item->getBaseTaxAmount();
                    
                        $baseRowTotal = ($item->getBaseRowTotal()- $itemBaseDiscountAmount+ $baseTaxAmount);                    
                        $taxAmount = $item->getTaxAmount();
                    
                        $rowTotal = ($item->getRowTotal()- abs($item->getDiscountAmount()) + $taxAmount);
                    
                        $itemWithBaseRowTotal[] = [
                            'item_id' => $itemId,
                            'base_row_total' => $baseRowTotal
                        ];                    
                        $basePrice = $item->getBasePrice();
                        $baseOriginalPrice = $item->getBaseOriginalPrice();
                    
                        $productAttributeData = $this->getProductAttributeData(
                            $product,
                            $childProductSku,
                            $storeId
                        );
                    
                        $vendorName = $productAttributeData['vendor_name'];
                        $hsnCode = $productAttributeData['hsn_code'];
                    
                        [$vendorId, $commission] = $this->getRegisteredVendorId(
                            $vendorName
                        );
                    
                        $vendorTp = $productAttributeData['vendor_tp'];
                        $domesticPrice = $productAttributeData['domestic_price'];
                    
                        $costToLoom = $this->calculateCostToLoom(
                            $vendorTp,
                            $domesticPrice,
                            $commission
                        );
                    
                        $taxRate = $this->getTaxRateByHsnCode(
                            $hsnCode,
                            $costToLoom
                        );
                    
                        /**
                         * BuyXGetY fields
                         */
                        $isBuyXGetYFree = $item->getIsBuyxgetyFree();
                    
                        $buyXGetYScheme = $item->getBuyxgetyScheme();
                    
                        $isBuyxgetyEligible = $item->getIsBuyxgetyEligible();
                    
                        $schemeInProduct = $productAttributeData['buyXgetY_scheme'] ?? '';
                    
                        /**
                         * Show scheme name only if:
                         * - customer actually availed scheme
                         * - current item belongs to scheme product
                         */
                        $showSchemeName = 0;
                       
                        if (
                            $hasEligibleScheme &&
                            $buyXGetYScheme &&
                            $schemeInProduct === $buyXGetYScheme
                        ) {
                            $showSchemeName = 1;
                        }
                        /**
                         * save data in sales_order_item
                         */
                        [$dispatchedDate, $returnOption]
                            = $this->saveDataInOrderItemRepo(
                                $itemId,
                                $productAttributeData,
                                $isBuyxgetyEligible
                            );
                    
                        /**
                         * check gift message
                         */
                        $giftMsg = $item->getGiftMsg();
                    
                        $giftFrom = $item->getGiftFrom();
                    
                        if($giftMsg){
                    
                            $enableCheckNoteBtn = 1;
                    
                            $addOrderNotes['gift_msg'] = 'Gift Message';
                    
                            $order->addStatusHistoryComment(
                                'ItemId : '.$itemId.
                                ' - Gift Message : '.$giftMsg.
                                ' - Gift From : '.$giftFrom,
                                false
                            )->save();
                        }

                        // add gift box functionality
                        // check if item is gift box then add note in order notes and enable check note button
                        if ($this->isGiftBoxSku($childProductSku)) {
                            $enableCheckNoteBtn = 1;
                            $addOrderNotes['gift_box'] = 'Gift Box' . ($giftBoxHasMsg ? ' + message' : '');
                        }
                        $isInGiftBox = (int)$item->getIsInGiftBox();
                        $giftBoxItemId = $isInGiftBox ? $item->getGiftBoxItemId() : null;
                    
                        $row = [
                            'parent_id' => $parentId,
                            'item_id' => $itemId,
                            'item_last_status' => $itemLastStatus,
                            'item_name' => $itemName,
                            'sku' => $childProductSku,
                            'parent_sku' => $productAttributeData['parent_sku'],
                            'product_short_name' => $productAttributeData['product_short_name'],
                            'product_options' => serialize($productOptions),
                            'product_id' => $productId,
                            'qty_ordered' => $itemQtyOrdered,
                            'price' => $basePrice,
                            'original_price' => $baseOriginalPrice,
                            'base_discount_amount' => round($itemBaseDiscountAmount),
                            'domestic_price' => $domesticPrice,
                            'domestic_special_price' => $productAttributeData['domestic_special_price'],
                            'row_total' => $rowTotal,
                            'base_row_total' => $baseRowTotal,
                            'vendor_tp' => $vendorTp,
                            'cod_available' => $productAttributeData['is_cod'],
                            'category_name' => $productAttributeData['category_name'],
                            'product_return_option' => $returnOption,
                            'dispatch_info' => $productAttributeData['dispatch_info'],
                            'custom_label_one' => $productAttributeData['custom_label_one'],
                            'hsn_code' => $hsnCode,
                            'loom_sku' => $productAttributeData['loom_sku'],
                            'atc_created_at' => $atcCreatedAt,
                            'express_shipping' => $productAttributeData['express_shipping'],
                            'vendor_name' => $vendorName,
                            'category_ids' => $productAttributeData['category_ids'],
                            'dispatched_date' => $dispatchedDate,
                            'custom_label_three' => $productAttributeData['custom_label_three'],
                            'vendor_id' => $vendorId,
                            'cost_to_loom' => $costToLoom,
                            'tax_rate' => $taxRate,
                            'gift_msg' => $giftMsg,
                            'gift_from' => $giftFrom,
                            'is_buyxgety_free' => $isBuyXGetYFree,
                            'buyxgety_scheme' => $buyXGetYScheme,
                            'is_buyxgety_eligible' => $isBuyxgetyEligible,
                            'show_scheme_name' => $showSchemeName,
                            'is_in_gift_box' => $isInGiftBox,
                            'gift_box_item_id' => $giftBoxItemId
                        ];
                    
                        if($parentOrderId && in_array($itemId, $parentItemId)){
                    
                            $row['return_status'] = 3;
                    
                            $row['return_date'] = date('Y-m-d H:i:s');
                        }
                    
                        $insertChildRow[] = $row;
                    }
                    if($insertChildRow){
                        $this->salesOrderItemRepo->insertMultiple($insertChildRow);
                    }
                    if($parentOrderId && $parentItemId){
                        $this->updateReturnTypeIn120($parentItemId, 3);
                    }
                    if($storeCredit){
                        $itemSc = $this->calculateAndSaveItemStoreCredit($itemWithBaseRowTotal, $storeCredit);
                    }
                    if($giftCardAmount){
                        $this->calculateAndSaveItemGiftcardAmount($itemWithBaseRowTotal, $giftCardAmount);
                    }
                    if($addOrderNotes){
                        $addOrderNotes = implode(', ', $addOrderNotes);
                        $oldNotes = $order->getOrderNotes();
                        if($oldNotes){
                            $order->setOrderNotes($oldNotes.', '.$addOrderNotes)->save();
                        }else{
                            $order->setOrderNotes($addOrderNotes)->save();
                        }
                    }
                    if($enableCheckNoteBtn){
                        $notesModel = $this->notesFactory->create()->load($orderId, 'order_id');
                        $notesModel->setOrderId($orderId)
                            ->setUserId(0)
                            ->setStatus(1)
                            ->save();

                        $connection = $this->resource->getConnection();
                        $sql = "UPDATE loom_sales_order SET check_notes='1' WHERE order_id='" . $orderId . "'";
                        $connection->query($sql);

                        foreach($giftBoxDetails as $box){
                            $order->addStatusHistoryComment(
                                'GiftBox ('.$box['sku'].') ItemId : '.$box['box_item_id'].
                                ' - From : '.$box['from'].
                                ' - Message : '.$box['message'],
                                false
                            )->save();
                        }
                    }
                }
            } else {
                if($parentOrderId){
                    $salesModel->setParentOrderId($parentOrderId)->save();
                    $parentItemIds = implode(',', $parentItemId);
                    $itemModel = $this->salesOrderItemRepo->getByItemId($parentItemIds);
                    foreach($itemModel as $item){
                        $item->setReturnStatus(3);
                        $item->setReturnDate(date('Y-m-d H:i:s'));
                        $this->salesOrderItemRepo->save($item);
                    }
                }
            }

            //  save data in sales_order_grid table
            if($vendorIncrementId == ''){
                $vendorIncrementId = $this->getVendorIncrementId($orderDate, $orderId);
            }
            $this->saveVendorIdInOrderGrid($incrementId, $vendorIncrementId);
        } catch(\Exception $e){
            $this->logger->info('saveSalesOrder => '. $e->getMessage());
        }       
    }

    /**
     * Check gift box sku function
     *
     * @param string $sku
     * @return bool
     */
    private function isGiftBoxSku($sku)
    {
        return class_exists(\Loom\GiftBox\Model\GiftBoxSkus::class)
            && \Loom\GiftBox\Model\GiftBoxSkus::isGiftBoxSku((string)$sku);
    }

    /**
     * Get gift box details function
     * sender name / message are saved on the gift box line item by Loom_GiftBox (one entry per box)
     *
     * @param Magento\Sales\Model\Order $order
     * @return array
     */
    private function getGiftBoxDetails($order)
    {
        $giftBoxDetails = [];
        foreach($order->getAllItems() as $item){
            if(!$this->isGiftBoxSku($item->getSku())){
                continue;
            }
            $from = (string)$item->getGiftBoxSenderName();
            $message = (string)$item->getGiftBoxMessage();
            if($from === '' && $message === ''){
                continue;
            }
            $giftBoxDetails[] = [
                'box_item_id' => $item->getId(),
                'sku' => $item->getSku(),
                'from' => $from,
                'message' => $message
            ];
        }
        return $giftBoxDetails;
    }

     /**
     * Get vendor increment id function
     *
     * @param steing $orderDate
     * @param int $orderId
     * @return string
     */
    private function getVendorIncrementId($orderDate, $orderId)
    {
        $timestamp = strtotime($orderDate ?? date('Y-m-d H:i:s')).$orderId;
        $hashcode = md5($timestamp);
        $vendorIncrementId = substr($hashcode,-12);
        return $vendorIncrementId;
    }

    /**
     * Get product attribute details function
     *
     * @param int $productId
     * @param string $childProductSku
     * @param int $storeId
     * @return array
     */
    protected function getProductAttributeData($product, $childProductSku, $storeId)
    {
        try{
            // $product = $this->productRepository->getById($productId, false, $storeId);
            $parentSku  =  $product->getSku();
            $loomSku = $product->getLoomSku();
            $vendorTransferPrice = $product->getVendorTp();
            $hsnCode    =  $product->getHsnCode();
            $productShortName = $product->getProductSortName();
            $customLabelOne = $product->getCustomLabel1();
            
            $vendorName = '';
            if($product->getManufacturer()){ 
                $vendorName = $product->getAttributeText('manufacturer');
            }
    
            $maincategoryName = '';
            if($product->getMainCategoryFilter()) {
                $maincategoryName = $product->getAttributeText('main_category_filter');
                if(is_array($maincategoryName)){
                    $maincategoryName = implode(',',$maincategoryName);
                }    
            }
    
            $codAvailbleName = '';
            if($product->getCodAvailable()) {
                $codAvailbleName = $product->getAttributeText('cod_available');
            }
            
            $expressShipping = 0;
            if ($product->getTwentyfourDispatch() == '614'){
                $expressShipping = 1;
            }
    
            $productReturnName = '';
            if($product->getDisplayCancelButton()) {                             
                $productReturnName = $product->getAttributeText('display_cancel_button');
            }

            $buyXgetYScheme = $product->getLoomBuyxgetyScheme();

            $categoryIds = $product->getCategoryIds();
            $categoryIdsString = implode(',', $categoryIds);

            $customLabelThree = "";
            if ($product->getCustomLabel3() != '') {
                $attributeValue = explode(',', $product->getCustomLabel3());
                $options = [];                
                if ($attributeValue) {
                    // Get the attribute object
                    $attribute = $this->eavConfig->getAttribute('catalog_product', 'custom_label_3');                            
                    // Get the option labels
                    foreach ($attributeValue as $optionId) {
                        $optionLabel = $attribute->getSource()->getOptionText($optionId);
                        $options[] = $optionLabel;
                    }
                }
                $customLabelThree = implode(',' , $options);
            }

            $dispatchInfoName = '';
            $childProduct = $this->productRepository->get($childProductSku, false, $storeId);
            $dispatchInfo  = $childProduct->getDispatchInfo();
            if($dispatchInfo) {                                
                $dispatchInfoName = $childProduct->getAttributeText('dispatch_info');
            }else{
                if($product->getDispatchInfo()){
                    $dispatchInfoName = $product->getAttributeText('dispatch_info');
                }
            }
    
            $specialPrice = 0;
            if($storeId == 1){
                $productPrice = $childProduct->getPrice();            
                if($childProduct->getSpecialPrice() > 0){
                    $productPrice = $childProduct->getSpecialPrice();
                    $specialPrice = $childProduct->getSpecialPrice();
                }
                $finalPrice = (float)$childProduct->getFinalPrice();
            } else {
                $domesticProduct = $this->productRepository->get($childProductSku, false, 1);
                $productPrice = $domesticProduct->getPrice(); 
                if($domesticProduct->getSpecialPrice() > 0){ 
                    $productPrice = $domesticProduct->getSpecialPrice();
                    $specialPrice = $domesticProduct->getSpecialPrice();
                }
                $finalPrice = (float)$domesticProduct->getFinalPrice();
            }
            return [
                'parent_sku' => $parentSku,
                'loom_sku' => $loomSku,
                'vendor_tp' => $vendorTransferPrice,
                'hsn_code' => $hsnCode,
                'product_short_name' => $productShortName,
                'custom_label_one' => $customLabelOne,
                'vendor_name' => $vendorName,
                'category_name' => $maincategoryName,
                'is_cod' => $codAvailbleName,
                'express_shipping' => $expressShipping,
                'return_option' => $productReturnName,
                'dispatch_info' => $dispatchInfoName,
                'domestic_price' => $productPrice,
                'domestic_special_price' => $specialPrice,
                'final_price' => $finalPrice,
                'custom_label_three' => $customLabelThree,
                'category_ids' => $categoryIdsString,
                'buyXgetY_scheme' => $buyXgetYScheme
            ];
        } catch(\Exception $e){
            $this->logger->info('getProductAttributeData =>'. $e->getMessage());
        }      
    }

    /**
     * Save vendor increment id function
     *
     * @param string $orderDate
     * @param int $orderId
     * @param int $incrementId
     */
    protected function saveVendorIdInOrderGrid($incrementId, $vendorIncrementId)
    {
        $connection = $this->resource->getConnection();
        $sql = "UPDATE sales_order_grid set vendor_increment_id = '".$vendorIncrementId."' WHERE increment_id = '".$incrementId."'";
        $connection->query($sql);
    }

    /**
     * Save data in sales order item table function
     *
     * @param int $itemId
     * @param int $productAttributeData
     */
    protected function saveDataInOrderItemRepo($itemId, $productAttributeData, $isBuyxgetyEligible)
    {
        $currentDate = date('Y-m-d');
        $dispatchedInfo = $productAttributeData['dispatch_info'];
        if($isBuyxgetyEligible){
            $returnOption = 'Only Size Exchange';
        }else {
            $returnOption = $productAttributeData['return_option'];
        }        
        $finalValue = 0;
        if($dispatchedInfo){
            switch ($dispatchedInfo) {
                case '1' :
                     $finalValue = '2';
                     break;
                case '3' :
                     $finalValue = '5';
                     break;
                case '5' :
                     $finalValue = '7';
                     break;
                case '7' :
                     $finalValue = '10';
                     break;
                case '10' :
                     $finalValue = '15';
                     break;
                case '15' :
                     $finalValue = '20';
                     break;
                case '20' :
                     $finalValue = '25';
                     break;
                case '25' :
                     $finalValue = '30';
                     break;
                case '30' :
                     $finalValue = '35';
                     break;
                case '35' :
                     $finalValue = '45';
                     break;
           }
           
        }
        $dispatchedDate = date('Y-m-d', strtotime($currentDate." +".$finalValue." days"));

        $update = [
            'dispatched_date' => $dispatchedDate,
            'domestic_price' => $productAttributeData['final_price'],
            'product_return_option' => $returnOption,
            // 'store_credit' => $itemSc
        ];
        $this->orderItemFactory->create()->load($itemId, 'item_id')->addData($update)->save();
        return [$dispatchedDate, $returnOption];
    }
    
    /**
     * Update return type
     */
    public function updateReturnTypeIn120($itemId, $returnType)
    {
        $itemModel = $this->salesOrderItemRepo->getByItemId($itemId);
        foreach($itemModel as $item){
            $item->setReturnStatus($returnType);
            $item->setReturnDate(date('Y-m-d H:i:s'));
            $this->salesOrderItemRepo->save($item);
        }
    }

    /**
     * Get vendor Id function
     *
     * @param string $vendorName
     * @return array
     */
    protected function getRegisteredVendorId($vendorName)
    {
       $vendorColl = $this->vendorRepo->getVendorName($vendorName);
       $vendorId = 0;
       $commissionPer = 0;
       $today = new \DateTime();
       if($vendorColl->getId()){
            $vendorId = $vendorColl->getId();
            $commissionColl = $this->vendorCommission->getByParentId($vendorId);
            if($commissionColl){
                foreach($commissionColl as $commission){
                    $fromDate = new \DateTime($commission->getFromDate() ? $commission->getFromDate() : '');
                    $toDate = new \DateTime($commission->getToDate() ? $commission->getToDate() : '');
                    if ($today >= $fromDate && $today <= $toDate) {
                        $commissionPer = $commission->getCommission();
                        break;
                    } 
                }
            }
       }   
       return [$vendorId, $commissionPer];
    }

    /**
     * Calculate cost to the loom function
     *
     * @param int $vendorTp
     * @param int $domesticPrice
     * @param int $commission
     * @return int
     */
    protected function calculateCostToLoom($vendorTp, $domesticPrice, $commission)
    {
        if($vendorTp){
            $costToLoom = $vendorTp;
        } else {
            $costToLoom = $domesticPrice * (100 - $commission) / 100;
        }
        return $costToLoom;
    } 
    
    /**
     * Get tax rate by hsn code function
     *
     * @param int $hsnCode
     * @return float
     */
    public function getTaxRateByHsnCode($hsnCode, $loomCost)
    {
        $taxRate = 18;
        if($hsnCode){
            if (strpos($hsnCode, '52') === 0) {
                $taxRate = 5;
            } elseif (strpos($hsnCode, '71') === 0) {
                $taxRate = 3;
            } elseif (strpos($hsnCode, '640') === 0) {
                $taxRate = 18;
            } elseif (strpos($hsnCode, '62') === 0) {
                if ((float)$loomCost <= 1050) {
                    $taxRate = 5;
                } else if ((float)$loomCost > 1050) {
                    $taxRate = 12;
                }
            }
        }       
        return $taxRate;
    }

    /**
     * Undocumented function
     *
     * @param float $baseRowTotal
     * @param float $orderBaseSubTotal
     * @param float $storeCredit
     * @return int
     */
    public function calculateAndSaveItemStoreCredit($itemWithBaseRowTotal, $storeCredit)
    {
        return $this->splitOrderAmountOnItems($itemWithBaseRowTotal, $storeCredit, 'store_credit');
    }

    /**
     * Split the gift card amount used on the order across its items
     *
     * @param array $itemWithBaseRowTotal
     * @param float $giftCardAmount
     * @return bool
     */
    public function calculateAndSaveItemGiftcardAmount($itemWithBaseRowTotal, $giftCardAmount)
    {
        return $this->splitOrderAmountOnItems($itemWithBaseRowTotal, $giftCardAmount, 'giftcard_amount');
    }

    /**
     * Share an order level amount between the items in proportion to their base row total
     *
     * @param array $itemWithBaseRowTotal
     * @param float $amount
     * @param string $column column of sales_order_item / loom_sales_order_item to update
     * @return bool
     */
    private function splitOrderAmountOnItems($itemWithBaseRowTotal, $amount, $column)
    {
        try{
            $totalBaseRowTotal = array_sum(array_column($itemWithBaseRowTotal, 'base_row_total'));
            if(!$totalBaseRowTotal){
                return true;
            }
            if($amount > $totalBaseRowTotal){
                $amount = $totalBaseRowTotal;
            }
            $connection = $this->resource->getConnection();
            foreach($itemWithBaseRowTotal as $item){
                $itemId = $item['item_id'];
                $baseRowTotal = $item['base_row_total'];
                $itemAmount = ( $baseRowTotal / $totalBaseRowTotal ) * $amount;
                $itemAmount = round($itemAmount);
                $sql = "UPDATE sales_order_item set ".$column." = '".$itemAmount."' WHERE item_id = '".$itemId."'";
                $connection->query($sql);
                // update loom_sales_order_item table
                $sql = "UPDATE loom_sales_order_item set ".$column." = '".$itemAmount."' WHERE item_id = '".$itemId."'";
                $connection->query($sql);
            }
            return true;
        } catch(\Exception $e){
            $this->logger->info('splitOrderAmountOnItems ('.$column.') error =>'. $e->getMessage());
        }
        return true;
    }
}