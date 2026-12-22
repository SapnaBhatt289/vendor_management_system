<?php
namespace Loom\VMS\Ui\Component\DataProvider\Form;

use Loom\VMS\Model\ResourceModel\ReallotmentPriority\CollectionFactory;

class PriorityFormProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /**
     * @var array
     */
    protected $loadedData;
    protected $priorityCollFactory;
    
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
        CollectionFactory $priorityCollFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $priorityCollFactory->create();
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
        $priorties = $this->collection->getItems();
            
        foreach ($priorties as $priorty) {
            $data = [];
            $data['genera_details'] = [
                "entity_id" => $priorty->getId(),
                "priority_one" => $priorty->getPriorityOne(),
                'priority_two' => $priorty->getPriorityTwo(),
                "priority_three" => $priorty->getPriorityThree(),
                'priority_four' =>  $priorty->getPriorityFour(),
                'priority_five' => $priorty->getPriorityFive(),
                'priority_six' => $priorty->getPrioritySix(),
                'priority_seven' => $priorty->getPrioritySeven(),
                'priority_eight' => $priorty->getPriorityEight(),
                'priority_nine' => $priorty->getPriorityNine(),
                'priority_ten' => $priorty->getPriorityTen(),
                'schedule_date' => $priorty->getScheduleDate(),
                'expiry_date' => $priorty->getExpiryDate()
            ];
            $this->loadedData[$priorty->getId()] = $data;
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
