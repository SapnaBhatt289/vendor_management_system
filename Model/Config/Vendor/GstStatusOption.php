<?php

namespace Loom\VMS\Model\Config\Vendor;

use Magento\Framework\Option\ArrayInterface;

class GstStatusOption implements ArrayInterface
{

      /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
            return [
                ['value' => '', 'label' => __('Select Status')],
                ['value' => 'registered', 'label' => __('Registered')],
                ['value' => 'unregistered', 'label' => __('Unregistered')],
                ['value' => 'composition', 'label' => __('Registered Under Composition Scheme')],
            ];
    }
}
