<?php
/**
 * @category  Loom
 * @package   Loom_VMS
 * @author    Sapna Bhatt
 */

namespace Loom\VMS\Observer;
 
use Magento\Framework\Event\ObserverInterface;
use Loom\VMS\Helper\Data;
use Magento\Quote\Model\QuoteFactory;
use Loom\ImportCustomTable\Model\Adapter\EasyInsight;
use Magento\Framework\App\ObjectManager;

class SalesOrderPlaceAfter implements ObserverInterface
{
    public const COD = 'cashondelivery';
    public const FREE = 'free';
    public const PAYPAL = 'paypal_express';
    public const PROCESSING = 'processing'; 

    /**
     * @var Data
     */
    protected $helper;

     /**
     * @var QuoteFactory
     */
    protected $quoteFactory; 

      /**
     * @var EasyInsight
     */
    protected $easyInsight;

    /**
     * Construct function
     *
     * @param Data $helper
     */
    public function __construct(
        Data $helper,
        QuoteFactory $quoteFactory,
        EasyInsight $easyInsight = null
    ) {     
        $this->helper = $helper; 
        $this->quoteFactory = $quoteFactory;   
        $this->easyInsight = $easyInsight ?? ObjectManager::getInstance()->get(EasyInsight::class);  
    }

    /**
     * Execute function
     *
     * @param \Magento\Framework\Event\Observer $observer
     * @return void
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {   
        $order = $observer->getEvent()->getOrder(); 
        try{
            if($order->getId()){                
                 // send order msg
                $payment = $order->getPayment();
                $method = $payment->getMethodInstance();
                
                // send paypal order data to CAPI
                if($method->getCode() == self::PAYPAL && $order->getStatus() == self::PROCESSING){
                    $billingAddress = $order->getBillingAddress();
                    $billingFirstName = trim($billingAddress->getFirstName());
                    $shippingAddress = $order->getShippingAddress();
                    $shippingFirstName = trim($shippingAddress->getFirstName());
                    if(substr($billingFirstName, 0, 1) != "$" && substr($shippingFirstName, 0, 1) != "$"){
                        $this->easyInsight->sendDataToEasyInsight($order);
                    }  
                }

                  // saved data for ATC
                  if ($order->getRemoteIp()) {
                    $quote = $this->quoteFactory->create()->load($order->getQuoteId());
                    $quoteItemsAtc = [];   
                    $quoteItemGiftMsg = [];
                    $quoteItemGiftFrom = [];                 
                    if ($quote->getId()) {
                        foreach ($quote->getAllItems() as $qItem) {
                            $quoteItemsAtc[$qItem->getId()] = $qItem->getCreatedAt();
                            $quoteItemGiftMsg[$qItem->getId()] = (string) ($qItem->getData('gift_message') ?? '');
                            $quoteItemGiftFrom[$qItem->getId()] = (string) ($qItem->getData('gift_from') ?? '');
                        }
                    }                    
                    foreach ($order->getAllItems() as $oItem) {
                        $qid = $oItem->getQuoteItemId();
                
                        if (!empty($quoteItemsAtc[$qid])) {
                            $oItem->setData('atc_created_at', $quoteItemsAtc[$qid]);
                        }
                        if (!empty($quoteItemGiftMsg[$qid])) {
                            $oItem->setData('gift_msg', trim($quoteItemGiftMsg[$qid]));
                        }
                        if (!empty($quoteItemGiftFrom[$qid])) {
                            $oItem->setData('gift_from', trim($quoteItemGiftFrom[$qid]));
                        }
                    }                    
                    $order->save(); // saves all items too
                }

                // create auto invoice for COD
                if(strtolower($method->getCode()) == self::COD || strtolower($method->getCode()) == self::FREE){                   
                    $order = $this->helper->createInvoice($order);
                    if($order->hasInvoices()){
                        $order->addStatusHistoryComment('Automatically INVOICED', false)->save();
                    }                    
                }

                // save data loom_sales_order
                $this->helper->saveSalesOrder($order);
            }
            
        }catch(\Exception $e){
            $this->helper->logger->info('SalesOrderPlaceAfter => '. $e->getMessage());
        }        
    }
}