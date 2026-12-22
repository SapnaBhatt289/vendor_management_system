<?php
namespace Loom\VMS\Ui\Component\DataProvider\Form;

use Loom\VMS\Model\ResourceModel\Vendor\CollectionFactory;

class VendorFormDataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /**
     * @var array
     */
    protected $loadedData;
    protected $vendorCollFactory;
    
    /**
     * Constructor
     *
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $storeCollectionFactory
     * @param \Magento\Store\Model\StoreManagerInterface $storemanager
     * @param \Webkul\SellerStorePickup\Helper\Data $helper
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $vendorCollFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $vendorCollFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * Get data
     *
     * @return array
     */
    public function getData()
    {
        $this->loadedData = [];
        $vendor = $this->collection->getItems();
            
        foreach ($vendor as $_vendor) {
            $data = [];
            $data['store_general_details'] = [
                "entity_id" => $_vendor->getId(),
                "vendor_name" => $_vendor->getVendorName(),
                'phone_number' => $_vendor->getPhoneNUmber(),
                "gst_status" => $_vendor->getGstStatus(),
                "gst_number" => $_vendor->getGstNumber(),
                "email" => $_vendor->getEmail(),
                'billing_address' => $_vendor->getBillingAddress(),
                'state' => $_vendor->getState(),
                'billing_name' => $_vendor->getBillingName(),
                'shipping_address' => $_vendor->getShippingAddress()
            ];
            $data['account_details_field'] = [
                'account_name' => $_vendor->getAccountName(),
                'account_number' => $_vendor->getAccountNumber(),
                'ifsc' => $_vendor->getIfsc()
            ];
            $data['schedule_realloment'] = [
                'reallotment_status' => explode(',', $_vendor->getReallotmentStatus() ? $_vendor->getReallotmentStatus() : ''),
            ];
            $this->loadedData[$_vendor->getId()] = $data;
        }
        if (!empty($this->loadedData)) {
            return $this->loadedData;
        }
    }

    /**
     * Get meta function
     *
     * @return array
     */
    public function getMeta()
    {
        $meta = parent::getMeta();
        return $meta;
    }
}
