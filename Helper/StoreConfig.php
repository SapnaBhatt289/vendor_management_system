<?php
namespace Loom\VMS\Helper;

use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Catalog\Model\ProductFactory;
use Magento\Catalog\Helper\Image;
use Magento\Framework\Json\Helper\Data;
use Magento\Directory\Model\ResourceModel\Region\CollectionFactory as RegionCollFactory;
use Loom\VMS\Model\Session as VendorSession;
use Loom\VMS\Model\Adapter\Razorpay;
use Loom\VMS\Logger\Logger;


class StoreConfig extends \Magento\Framework\App\Helper\AbstractHelper
{
    protected $_scopeConfig;
    private $adapter;

    /**
     * @var Session
     */
    public $vmsSession;
    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    public $_storeManager;

     /*
     * @var CookieManagerInterface
     */
    protected $customCookieManager;

    /**
     * @var EncryptorInterface
     */
    protected $encryptor;

    /**
     * @var \Magento\Catalog\Helper\Image
     */
    protected $imageHelper;

    /**
     * @var ProductFactory
     */
    protected $productModel;

    public $logger;

    /**
     * @var Data
     */
    protected $jsonHelper;

    /**
     * @var RegionCollFactory
     */
    protected $regionFactory;

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        Logger $logger,
        Razorpay $adapter = null,
        StoreManagerInterface $storeManager = null,
        VendorSession $vmsSession = null,
        CookieManagerInterface $customCookieManager= null,
        EncryptorInterface $encryptor = null,
        Image $imageHelper = null,
        ProductFactory $productModel = null,
        Data $jsonHelper = null,
        RegionCollFactory $regionFactory = null
    ){
        $this->_scopeConfig = $context->getScopeConfig();
        $this->logger = $logger;
        $this->adapter = $adapter ?? ObjectManager::getInstance()->get(Razorpay::class);
        $this->_storeManager = $storeManager ?? ObjectManager::getInstance()->get(StoreManagerInterface::class);
        $this->vmsSession = $vmsSession ?? ObjectManager::getInstance()->get(VendorSession::class);
        $this->customCookieManager = $customCookieManager ?? ObjectManager::getInstance()->get(CookieManagerInterface::class);
        $this->encryptor = $encryptor ?? ObjectManager::getInstance()->get(EncryptorInterface::class);
        $this->imageHelper = $imageHelper ?? ObjectManager::getInstance()->get(Image::class);
        $this->productModel = $productModel ?? ObjectManager::getInstance()->get(ProductFactory::class);
        $this->jsonHelper = $jsonHelper ?? ObjectManager::getInstance()->get(Data::class);
        $this->regionFactory = $regionFactory ?? ObjectManager::getInstance()->get(RegionCollFactory::class);
        parent::__construct($context);
    }

    /**
     * Get json helper function
     *
     * @return Magento\Framework\Json\Helper\Data
     */
    public function getJsonHelper()
    {
        return $this->jsonHelper;
    }
    /**
     * Log data function
     *
     * @param string $log
     * @return void
     */
    public function logDataInLogger($log)
    {
        $this->logger->info($log);
    }

     /**
     * Get key id function
     *
     * @return string
     */
    public function getKeyId()
    {
        $keyId = $this->_scopeConfig->getValue(
            'loom/razorpay_x/api_key',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
       return $keyId;
    }

    /**
     * Get secret key function
     *
     * @return string
     */
    public function getSecretKey()
    {
        $secretKey = $this->_scopeConfig->getValue(
            'loom/razorpay_x/key_secret',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
        return $secretKey;
    }

    /**
     * Getrazorpay source account number function
     *
     * @return int
     */
    public function getAccountNumber()
    {
        $accountNumber = $this->_scopeConfig->getValue(
            'loom/razorpay_x/account_number',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
        return $accountNumber;
    }

     /**
     * Get admin user id
     *
     * @return string
     */
    public function getAdminUserIdForVMS()
    {
        $adminId = $this->_scopeConfig->getValue(
            'loom/vms/admin_id',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
        return $adminId;
    }

     /**
     * Enable coulmn for vendor
     *
     * @return string
     */
    public function enableColumn()
    {
        $enable = $this->_scopeConfig->getValue(
            'loom/vms/enable_column',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
        return $enable;
    }

    /**
     * Validate Bank details function
     *
     * @param array $postData
     * @return array
     */
    public function validateBankDetails($postData)
    {
        try{
            $rzrKeyId = $this->getKeyId(); 
            $rzrSecretKey = $this->getSecretKey();
            $accountNumber = $this->getAccountNumber();
            
            if(isset($postData['account_details_field'])){
                $accDetails = $postData['account_details_field'];
                $accName = $accDetails['account_name'];
                $accNumber = $accDetails['account_number'];
                $ifsc = $accDetails['ifsc'];
            } else {
                $accName = $postData['account_name'];
                $accNumber = $postData['account_number'];
                $ifsc = $postData['ifsc'];
            }
            
            $emailArr = explode(',', $postData['email']);
            $email = $emailArr[0];
    
            $param = [
                'source_account_number' => $accountNumber,
                'validation_type' => 'pennyiless',
                'fund_account' => [
                    'account_type' => 'bank_account',
                    'bank_account' => [
                        'name' => $accName,
                        'ifsc' => $ifsc,
                        'account_number' => $accNumber
                    ],
                    'contact' => [
                        'name' => $accName,
                        "email" => $email,
                        "contact" => $postData['phone_number'],
                        "type" => "vendor"
                    ]
                ]
            ];
    
            $postParam = json_encode($param);
            $validateBankDetails = $this->adapter->validateBankAccount($postParam, $rzrKeyId, $rzrSecretKey);
            $response = json_decode($validateBankDetails, true); 
    
            if(isset($response['status']) && $response['status'] == 'completed') {
                // if(isset($response['validation_results']) && $response['validation_results']['account_status'] == 'active' && $response['validation_results']['name_match_score'] > 70){
                if(isset($response['validation_results']) && $response['validation_results']['account_status'] != 'active'){
                    $fundAccId = $response['fund_account']['id'];
                    $return = [
                        'success' => true,
                        'fund_acc_id' => $fundAccId,
                        'message' => 'Details as saved successfullly. Name match score is : '.$response['validation_results']['name_match_score']
                    ];
                }
            } else if(isset($response['status']) &&  $response['status'] == 'created'){
                $favId = $response['id'];
                sleep(15);
                $response = $this->adapter->reValidate($favId, $rzrKeyId, $rzrSecretKey);
                $response = json_decode($response, true);
                // if(isset($response['validation_results']) && $response['validation_results']['account_status'] == 'active' && $response['validation_results']['name_match_score'] > 70){
                if(isset($response['validation_results']) && $response['validation_results']['account_status'] != 'valid'){
                    $fundAccId = $response['fund_account']['id'];
                    $return = [
                        'success' => true,
                        'fund_acc_id' => $fundAccId,
                        'message' => 'Details as saved successfullly. Name match score is : '.$response['validation_results']['name_match_score']
                    ];
                }
            } else {
                $return = [
                    'success' => false,
                    'message' => isset($response['error']) ? $response['error']['description'] : 'Please check the bank details'
                ];
            }

        }catch(\Exception $e){
            $return = [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
        return $return;
    }

    /**
     * Getmedia url function
     *
     * @return string
     */
    public function getMediaUrl()
    {
        return $this->_storeManager->getStore()->getBaseUrl(
            \Magento\Framework\UrlInterface::URL_TYPE_MEDIA
        );
    }

    /**
     * Is user logged in function
     *
     * @return boolean
     */
    public function isUserLoggedIn()
    {
        return $this->vmsSession->isLoggedIn();
    }

    /**
     * Is admin logged in function
     *
     * @return boolean
     */
    public function isAdminLoggedIn()
    {
        return $this->vmsSession->isAdminLoggedIn();
    }

    /**
     * Get vendor id form cookie function
     *
     * @return int
     */
    public function getVendorIdFromCookie()
    {
        $encryptedId = $this->customCookieManager->getCookie('loom_vendor'); 
        $vendorId = 0;
        if($encryptedId){
            $vendorId = $this->encryptor->decrypt($encryptedId);
        }
        return $vendorId;
    }

    /**
     * Get User Id function
     *
     * @return int
     */
    public function getUserId()
    {
        return $this->vmsSession->getUserId();
    }

    /**
     * Get admin id form cookie function
     *
     * @return int
     */
    public function getAdminIdFromCookie()
    {
        $encryptedId = $this->customCookieManager->getCookie('loom_manager'); 
        $adminId = 0;
        if($encryptedId){
            $adminId = $this->encryptor->decrypt($encryptedId);
        }
        return $adminId;
    }
    
    /**
     * Get user permission function
     *
     * @return bool
     */
    public function getUserPermission()
    {
        return $this->vmsSession->getUserPermission();
    }
    /**
     * Get Product Image function
     *
     * @param int $productId
     * @return array
     */
    public function getProductImage($productId, $isSku = false)
    {
        if($isSku) {
            $productId = $this->productModel->create()->getIdBySku($productId);
        }
        $product = $this->productModel->create()->load($productId);
        $name = $product->getName();   
        $smallImg = $this->imageHelper->init($product, 'small_image', ['type'=>'small_image'])->keepAspectRatio(true)->resize('160','212')->getUrl();
        $thumbnail = $this->imageHelper->init($product, 'thumbnail_image', ['type'=>'thumbnail'])->getUrl();
        $store = $this->_storeManager->getStore();
        $previewUrl = $store->getBaseUrl() . 'productpreview/product/preview?id=' . urlencode($productId);
        $return = [
            'small_img' => $smallImg,
            'thumbnail' => $thumbnail,
            'preview_url' => $previewUrl,
            'name' => $name
        ];
        return $return;
    }

    /**
     * Get Product option function
     *
     * @param array $productOption
     * @return string
     */
    public function getProductOption($productOption)
    { 
        $itemOptions = [];
        $oldSize = '';
        $newSize = '';
        $itemOptionsArray =[];
        if ($this->isSerialized($productOption)) {
            $itemOptionsArray = unserialize($productOption);                        
        } else {
            $oldSize = $productOption;
        }

        if(isset($itemOptionsArray['info_buyRequest']['new_size'])){
            $newSize = $itemOptionsArray['info_buyRequest']['new_size'];
        }
        if (isset($itemOptionsArray['attributes_info'])) {
            foreach ($itemOptionsArray['attributes_info'] as $option) {
                if ($itemOptions != '') {
                    $oldSize = $option['value'];
                }
            }
        }
        
        $itemOptions = [
            'old_size' => $oldSize,
            'new_size' => $newSize
        ];
        return $itemOptions;
    }

    /**
     * Check if serialize function
     *
     * @param array $str
     * @return boolean
     */
    private function isSerialized($str) {
        return ($str == serialize(false) || @unserialize($str) !== false);
    }

    /**
     * Get State name function
     *
     * @param string $stateCode
     * @return string
     */
    public function getStateName($stateCode)
    {
        $regionColl = $this->regionFactory->create()->addFieldToFilter('country_id', 'IN')->addFieldToFilter('code', $stateCode)->getFirstItem();
        return $regionColl->getDefaultName();
    }

    /**
     * Get State code function
     *
     * @param string $state
     * @return string
     */
    public function getStateCode($state)
    {
        $regionColl = $this->regionFactory->create()->addFieldToFilter('country_id', 'IN')->addFieldToFilter('default_name', $state)->getFirstItem();
        return $regionColl->getCode();
    }
      /**
     * Convert into words function
     *
     * @param float $number
     * @return string
     */
    public function NumberintoWords($number)
    { 
        $number_after_decimal = round($number - ($num = floor($number)), 2) * 100;
        $amt_hundred = null;
        $count_length = strlen($num);
        $x = 0;
        $string = array();
        $change_words = array(
            0 => 'Zero', 1 => 'One', 2 => 'Two',
            3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
            7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
            13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
            16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
            19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
            40 => 'Fourty', 50 => 'Fifty', 60 => 'Sixty',
            70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
        );
        $here_digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
        while ($x < $count_length) {
            $get_divider = ($x == 2) ? 10 : 100;
            $number = floor($num % $get_divider);
            $num = floor($num / $get_divider);
            $x += $get_divider == 10 ? 1 : 2;
            if ($number) {
                $add_plural = (($counter = count($string)) && $number > 9) ? 's' : null;
                $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
                $string[] = ($number < 21) ? $change_words[$number] . ' ' . $here_digits[$counter] . $add_plural . '
        ' . $amt_hundred : $change_words[floor($number / 10) * 10] . ' ' . $change_words[$number % 10] . '
        ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred;
            } else $string[] = null;
        }
        $implode_to_Words = implode('', array_reverse($string));
        $get_word_after_point = 0;
        if ($number_after_decimal > 0) {
            $get_word_after_point = "Point " .
                $change_words[(int)($number_after_decimal / 10)] . " " .
                $change_words[$number_after_decimal % 10];
        }
        return ($implode_to_Words ? $implode_to_Words : ' ') . $get_word_after_point.' Only';
    }

    /**
     * Calculate IGST function
     *
     * @param Loom\VMS\Model\SalesOrderItem $itemColl
     * @param array $params
     * @param string $rcNumber
     * @return array
     */
    public function calculateIgst($challanParam)
    {
        $totalTaxableValue = 0;
        $totalTaxAmount = 0;
        $totalFinalAmount = 0;
        $itemsArr = [];
        $params = $challanParam['post_param'];

        if(isset($challanParam['return_challan'])) {
            $entityIdMap = $challanParam['mapped_id'];
            $itemRepo = $challanNumber['item_repo'];
            $vendorId = $challanParam['vendor_id'];
            foreach ($entityIdMap as $entityId => $itemId) {
                $item = $itemRepo->getOrderItemCollection($vendorId,['item_id' => $itemColl]);
                $size = '';
                $itemOptions = $this->getProductOption($item->getProductOptions());
                if($itemOptions['new_size'] != ''){
                    $size = $itemOptions['new_size'];
                } else {
                    $size = $itemOptions['old_size'];
                }
                $loomCost = $item->getCostToLoom();
                $taxRatePercent = $item->getTaxRate();
    
                $taxRate = 1 + ($taxRatePercent / 100);
                $taxableValue = $loomCost / $taxRate;
                $taxAmount = ($taxableValue * ($taxRatePercent / 100));
                $finalAmount = $taxableValue + $taxAmount; 
    
                $totalTaxableValue += $taxableValue;
                $totalTaxAmount += $taxAmount;
                $totalFinalAmount += $finalAmount;
    
                $row = [
                    'stock_id' => $entityId,
                    'item_id' => $item->getItemId(),
                    'item_name' => $item->getItemName(),
                    'sku' => $item->getParentSku(),
                    'size' => $size,
                    'hsn_code' => $item->getHsnCode(),
                    'qty_ordered' => $item->getQtyOrdered(),
                    'cost_to_loom' => $item->getCostToLoom(),
                    'taxable_amt' => number_format($taxableValue, 2),
                    'igst_rate' => number_format($taxRatePercent, 2),
                    'igst_amt' => number_format($taxAmount, 2),
                    'invoice_amt' => number_format($finalAmount, 2),
                ];
                $itemsArr[] = $row;
            }

        } else if(isset($challanParam['rough_estimate'])) {
            $itemColl = $challanParam['cart_item'];            
            foreach($itemColl as $item){
                $size = '';
                $itemOptions = $this->getProductOption($item->getProductOptions());
                if($itemOptions['new_size'] != ''){
                    $size = $itemOptions['new_size'];
                } else {
                    $size = $itemOptions['old_size'];
                }
                $loomCost = $item->getCostToLoom();
                $taxRatePercent = $item->getTaxRate();
    
                $taxRate = 1 + ($taxRatePercent / 100);
                $taxableValue = $loomCost / $taxRate;
                $taxAmount = ($taxableValue * ($taxRatePercent / 100));
                $finalAmount = $taxableValue + $taxAmount; 
    
                $totalTaxableValue += $taxableValue;
                $totalTaxAmount += $taxAmount;
                $totalFinalAmount += $finalAmount;
    
                $row = [
                    'item_id' => $item->getItemId(),
                    'item_name' => $item->getItemName(),
                    'sku' => $item->getParentSku(),
                    'size' => $size,
                    'hsn_code' => $item->getHsnCode(),
                    'qty_ordered' => $item->getQtyOrdered(),
                    'cost_to_loom' => $item->getCostToLoom(),
                    'taxable_amt' => number_format($taxableValue, 2),
                    'igst_rate' => number_format($taxRatePercent, 2),
                    'igst_amt' => number_format($taxAmount, 2),
                    'invoice_amt' => number_format($finalAmount, 2),
                    'invoice_number' => $item->getDcNumber(),
                    'dc_number' => $item->getInvoiceNumber()
                ];
                $itemsArr[] = $row;
            }
        }
        
        $parentArr = [
            'vendor_id' => $params['vendor_id'],            
            'item_count' => $params['item_count'],
            'total_taxable_amt' => number_format($totalTaxableValue, 2),
            'total_gst_amt' => number_format($totalTaxAmount, 2),
            'total_invoice_amt' => number_format($totalFinalAmount, 2),
        ];
        
        if(isset($challanParam['rough_estimate'])){
            $parentArr['re_number'] = $challanParam['re_number'];
            $parentArr['status'] = $params['status'];
            $parentArr['user_id'] = $params['user_id'];
        } else if(isset($challanParam['return_challan'])) {
            $parentArr['rc_number'] =  $challanParam['rc_number'];
            $parentArr['awb'] = isset($params['awb']) ? $params['awb'] : '';
            $parentArr['courier_partner'] = isset($params['partner']) ? $params['partner'] : '';
        }

        return [$parentArr, $itemsArr];
    }

    /**
     * Calculate SGST CGST function
     *
     * @param Loom\VMS\Model\SalesOrderItem $itemColl
     * @param array $params
     * @param string $challanNumber
     * @return array
     */
    public function calculateSgstCgst($challanParam)
    {
        $totalTaxableValue = 0;
        $totalTaxAmount = 0;
        $totalFinalAmount = 0;
        
        $itemsArr = [];
        $params = $challanParam['post_param'];

        if(isset($challanParam['return_challan'])) {
            $entityIdMap = $challanParam['mapped_id'];
            $itemRepo = $challanParam['item_repo'];
            $vendorId = $challanParam['vendor_id'];

            foreach ($entityIdMap as $entityId => $itemId) {
                $item = $itemRepo->getOrderItemCollection($vendorId,['item_id' => $itemId]);
                $itemData = $item->getData();
                $size = '';
                $itemOptions = $this->getProductOption($itemData[0]['product_options']);
                if($itemOptions['new_size'] != ''){
                    $size = $itemOptions['new_size'];
                } else {
                    $size = $itemOptions['old_size'];
                }
                $loomCost = $itemData[0]['cost_to_loom'];
                $taxRatePercent = $itemData[0]['tax_rate'];
                $taxPercent = $taxRatePercent / 2;
                $taxRate = 1 + ($taxRatePercent / 100);
                $taxableValue = $loomCost / $taxRate;
                $taxAmountHalf = ($taxableValue * ($taxPercent / 100));
                $taxAmountTotal = $taxableValue * ($taxRatePercent / 100);
                $finalAmount = $taxableValue + $taxAmountTotal;
    
                $totalTaxableValue += $taxableValue;
                $totalTaxAmount += $taxAmountTotal;
                $totalFinalAmount += $finalAmount;
    
                $row = [
                    'stock_id' => $entityId,
                    'item_id' => $itemData[0]['item_id'],
                    'item_name' => $itemData[0]['item_name'],
                    'hsn_code' => $itemData[0]['hsn_code'],
                    'qty_ordered' => $itemData[0]['qty_ordered'],
                    'cost_to_loom' => number_format($loomCost, 2),
                    'taxable_amt' => number_format($taxableValue, 2),
                    'cgst_rate' => number_format($taxPercent, 2),
                    'cgst_amt' => number_format($taxAmountHalf, 2),
                    'sgst_rate' => number_format($taxPercent, 2),
                    'sgst_amt' =>  number_format($taxAmountHalf, 2),
                    'invoice_amt' => number_format($finalAmount, 2),
                ];
                $itemsArr[] = $row;
            }

        } else if(isset($challanParam['rough_estimate'])) {
            $itemColl = $challanParam['cart_item'];            
            foreach($itemColl as $item){
                $size = '';
                $itemOptions = $this->getProductOption($item->getProductOptions());
                if($itemOptions['new_size'] != ''){
                    $size = $itemOptions['new_size'];
                } else {
                    $size = $itemOptions['old_size'];
                }
                $loomCost = $item->getCostToLoom();
                $taxRatePercent = $item->getTaxRate();
                $taxPercent = $taxRatePercent / 2;
                $taxRate = 1 + ($taxRatePercent / 100);
                $taxableValue = $loomCost / $taxRate;
                $taxAmountHalf = ($taxableValue * ($taxPercent / 100));
                $taxAmountTotal = $taxableValue * ($taxRatePercent / 100);
                $finalAmount = $taxableValue + $taxAmountTotal;
    
                $totalTaxableValue += $taxableValue;
                $totalTaxAmount += $taxAmountTotal;
                $totalFinalAmount += $finalAmount;
    
                $row = [
                    'item_id' => $item->getItemId(),
                    'item_name' => $item->getItemName(),
                    'hsn_code' => $item->getHsnCode(),
                    'qty_ordered' => $item->getQtyOrdered(),
                    'cost_to_loom' => number_format($loomCost, 2),
                    'taxable_amt' => number_format($taxableValue, 2),
                    'cgst_rate' => number_format($taxPercent, 2),
                    'cgst_amt' => number_format($taxAmountHalf, 2),
                    'sgst_rate' => number_format($taxPercent, 2),
                    'sgst_amt' =>  number_format($taxAmountHalf, 2),
                    'invoice_amt' => number_format($finalAmount, 2),
                   'invoice_number' => $item->getDcNumber(),
                   'dc_number' => $item->getInvoiceNumber()
                ];
                $itemsArr[] = $row;
            }
        }
    
        $parentArr = [
            'vendor_id' => $params['vendor_id'],            
            'item_count' => $params['item_count'],
            'total_taxable_amt' => number_format($totalTaxableValue, 2),
            'total_gst_amt' => number_format($totalTaxAmount, 2),
            'total_invoice_amt' => number_format($totalFinalAmount, 2),
        ];
        
        if(isset($challanParam['rough_estimate'])){
            $parentArr['re_number'] = $challanParam['re_number'];
            $parentArr['status'] = $params['status'];
            $parentArr['user_id'] = $params['user_id'];
        } else if(isset($challanParam['return_challan'])) {
            $parentArr['rc_number'] =  $challanParam['rc_number'];
            $parentArr['awb'] = isset($params['awb']) ? $params['awb'] : '';
            $parentArr['courier_partner'] = isset($params['partner']) ? $params['partner'] : '';
        }

        return [$parentArr, $itemsArr];
    }

    /**
     * Get all filter function
     *
     * @param array $paramData
     * @return array
     */
    public function getFilterValues($paramData)
    {
        $filters = [
            'item_id'       => $paramData['item_id'] ?? '',
            'item_sku'      => $paramData['item_sku'] ?? '',
            'item_name'     => $paramData['item_name'] ?? '',
            'last_name'     => $paramData['last_name'] ?? '',
            'dc_number'     => $paramData['dc_number'] ?? '',
            'status'        => $paramData['status'] ?? '',
            'order_from'    => $paramData['order_from_date'] ?? '',
            'order_to'      => $paramData['order_to_date'] ?? '',
            'courier' => $paramData['courier'] ?? '',
            'awb' => $paramData['awb'] ?? '',
            'invoice_number' => $paramData['invoice_number'] ?? '',
            'item_count' => $paramData['item_count'] ?? '',
            'reallotable' => $paramData['reallotable'] ?? '',
            'reallocated' => $paramData['reallocated'] ?? '',
            'website_price_from' => $paramData['price_from_date'] ?? '', 
            'website_price_to' => $paramData['price_to_date'] ?? '',
            'loom_cost_from' => $paramData['loom-cost-from'] ?? '',
            'loom_cost_to' => $paramData['loom-cost-to'] ?? '',
            'dc_date_from' => $paramData['challan-date-from'] ?? '', 
            'dc_date_to' => $paramData['challan-date-to'] ?? '',
            'rcv_date_from' => $paramData['receive-date-from'] ?? '', 
            'rcv_date_to' => $paramData['receive-date-to'] ?? '',
            'dis_date_from' => $paramData['dispatch-date-from'] ?? '', 
            'dis_date_to' => $paramData['dispatch-date-to'] ?? '',
            'due_date_from' => $paramData['due-date-from'] ?? '', 
            'due_date_to' => $paramData['due-date-to'] ?? '',
        ];
        return array_filter($filters, fn($v) => $v !== '');
    }

    /**
     * Get active filters function
     *
     * @param array $filters
     * @return array
     */
    public function getActiveFilters($filters)
    {
        $labels = [
            'item_id' => 'Item Id',
            'item_sku' => 'Sku',
            'item_name' => 'Item Name',
            'last_name' => 'Last Name',
            'dc_number' => 'Challan No',
            'invoice_number' => 'Invoice No',
            'item_count' => 'Item Count',
            'awb' => 'AWB',
            'courier' => 'courier',
            'status' => 'Status',
            'order_from' => 'Order From',
            'order_to' => 'Order To',
            'reallotable' => 'Reallotable',
            'reallocated' => 'Reallocated',
            'website_price_from' => 'Price From',
            'website_price_to' => 'Price To',
            'loom_cost_from' => 'Loom Cost From',
            'loom_cost_to' => 'Loom Cost To',
            'dc_date_from' => 'Challan Date From',
            'dc_date_to' => 'Challan Date To',
            'rcv_date_from' => 'Receive Date To',
            'rcv_date_to' => 'Receive Date From',
            'dis_date_from' => 'Dispatch Date From',
            'dis_date_to' => 'Dispatch Date From',
            'due_date_from' => 'Due Date From',
            'due_date_to' => 'Due Date From',
        ];

        $active = [];
        foreach ($filters as $key => $value) {
            $active[$labels[$key] ?? $key] = $value;
        }
        return $active;
    }
}