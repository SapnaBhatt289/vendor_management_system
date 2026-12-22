<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\ReturnChallanRepository;
use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;

class VendorReturnCsv extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var ReturnChallanRepository
     */
    protected $rcRepo;

    /**
     * @var VendorRepository
     */
    protected $vendorRepo;

    /**
     * @var SalesOrderItemRepository
     */
    protected $itemRepo;

    public function __construct(
        Context $context,
        Logger $logger,
        ReturnChallanRepository $rcRepo,
        VendorRepository $vendorRepo,
        SalesOrderItemRepository $itemRepo
    ) {
        $this->logger = $logger;
        $this->rcRepo = $rcRepo;
        $this->vendorRepo = $vendorRepo;
        $this->itemRepo = $itemRepo;
        parent::__construct($context);
    }

    /**
     * Get order data by date filter
     *
     * @return json data
     */
    public function execute()
    {
        try {
            $params = $this->getRequest()->getParams();
            $rcId = $params['rc_id']; 
            $vendorId = $params['vendor_id'];
            $itemData = [];   
            $cgstAmt = 0;
            $sgstAmt = 0;
            $igstAmt = 0;
            $vendor = $this->vendorRepo->getById($vendorId);
            $rcList = $this->rcRepo->getList($rcId);
            foreach($rcList as $item){
                $cgstAmt += $item['cgst_amt'];
                $sgstAmt += $item['sgst_amt'];
                $igstAmt += $item['igst_amt'];
                $itemData[] = [
                    'Vendor Brand Name' => $vendor->getVendorName(),
                    'Vendor Billing Name' => $vendor->getBillingName(),
                    'GSTIN' => $vendor->getGstNumber(),
                    'State' => $vendor->getState(),
                    'Dc No' => $item['dc_number'],
                    'Invoice Number' => $item['invoice_number'],
                    'Product Name' => $item['item_name'],
                    'Sku' => $item['sku'],
                    'Size' => $item['size'],
                    'HSN' => $item['hsn_code'],
                    'Taxable Value' => $item['taxable_amt'],
                    'CGST%' => $item['cgst_rate'],
                    'CGST Amount'=> $item['cgst_amt'],
                    'SGST%' => $item['sgst_rate'],
                    'SGST Amount' => $item['sgst_amt'],
                    'IGST%' => $item['igst_rate'],
                    'IGST Amount' => $item['igst_amt'],
                    'Total Amount' => $item['invoice_amt'],
                    'Return Challan Number' => $item['rc_number'],
                    'AWB Number' => $item['awb'],
                    'Item Count' => $item['item_count'],
                    'Total Taxable Value' => $item['total_taxable_amt'],
                    'Total CGST' => $cgstAmt,
                    'Total SGST' => $sgstAmt,
                    'Total IGST' => $igstAmt,
                    'Total Challan Amount' => $item['total_invoice_amt'],
                ];
            }
            $result = [
                'success' => true,
                'msg' => 'Data has been Downloaded successfully.',
                'data' => $itemData
            ];
        } catch (\Exception $e){
            $this->logger->info('DownloadOrder =>'. $e->getMessage());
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