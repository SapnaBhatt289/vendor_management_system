<?php

namespace Loom\VMS\Cron;

use Loom\VMS\Helper\ReallotItem as HelperReallotItem;

class ReallotItem
{
    /**
     * @var HelperReallotItem
     */
    protected $helper;
    

    public function __construct(
        HelperReallotItem $helper      
    ){
        $this->helper = $helper;
    }

    public function Execute()
    {
        $this->helper->reallotItems();
    }
}