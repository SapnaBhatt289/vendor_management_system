<?php

namespace Loom\VMS\Model\Config\Vendor;

use Magento\Framework\Option\ArrayInterface;
use Magento\Directory\Model\ResourceModel\Region\CollectionFactory;

class PriorityOption implements ArrayInterface
{
    protected $regionFactory;

    public function __construct(
        CollectionFactory $regionFactory        
    ) {
        $this->regionFactory = $regionFactory;
    }

      /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        $regionArr = [];
        $regionArr[] =  ['value' => '', 'label' => __('Select State')];
        $regionArr[] =  ['value' => 'intl', 'label' => __('International')];
        $regionColl = $this->regionFactory->create()->addFieldToFilter('country_id', 'IN');
        foreach($regionColl as $region){
            $regionArr[] = [
                'value' => $region->getCode(),
                'label' => $region->getDefaultName()
            ];
        }
        return $regionArr;
    }
}
