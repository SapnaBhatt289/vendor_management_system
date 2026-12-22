<?php

namespace Loom\VMS\Ui\Component\Listing\Column\Reallotment;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Class Options
 */
class Options implements OptionSourceInterface
{
    /**
     * @var array
     */
    protected $options;

    /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        if ($this->options !== null) {
            return $this->options;
        }
        $result = [];
        $result[] = ['value' => 'exclude', 'label' => 'No Reallotment'];
        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($weekdays as $day) {
            $result[] = ['value' => strtolower($day), 'label' => $day];
        }
        $this->options = $result;

        return $this->options;
    }
}
