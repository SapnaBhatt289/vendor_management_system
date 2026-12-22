<?php
namespace Loom\VMS\Ui\Component\DataProvider\Form;

use Loom\VMS\Model\ResourceModel\VendorManager\CollectionFactory;

class VendorManagerFormProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /**
     * @var array
     */
    protected $loadedData;
    protected $vendorManagerCollFactory;
    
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
        CollectionFactory $vendorManagerCollFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $vendorManagerCollFactory->create();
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
            $data['genera_details'] = [
                "entity_id" => $_vendor->getId(),
                "user_name" => $_vendor->getUserName(),
                'phone_number' => $_vendor->getPhoneNUmber(),
                "user_email" => $_vendor->getUserEmail()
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
