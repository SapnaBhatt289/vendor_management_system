<?php

namespace Loom\VMS\Cron;

use Loom\VMS\Model\Repository\VendorRepository;
use Loom\VMS\Model\Repository\SalesOrderItemRepository;

class UpdateOntimeStatus
{
    /**
     * @var VendorRepository
     */
    protected $vendorRepo;
    /**
     * @var SalesOrderItemRepository
     */
    protected $salesItemRepo;

    public function __construct(
        VendorRepository $vendorRepo,
        SalesOrderItemRepository $salesItemRepo
    ){
        $this->vendorRepo = $vendorRepo;
        $this->salesItemRepo = $salesItemRepo;
    }

    public function Execute()
    {
        $vendorIds = [];
        $todayDate = date('Y-m-d');
        $notUpdateVendor = $this->vendorRepo->getList()->addFieldToFilter('ontime_updated_at', ['nlike', $todayDate])->addFieldToSelect('id');
        foreach($notUpdateVendor as $vendor){
            $vendorIds[] = $vendor->getId();
        }
        $vendorId = implode(',', $vendorIds);
        $this->salesItemRepo->UpdateOntimeStatus($vendorId);
        $this->vendorRepo->updateOntimeDate($vendorId);
    }
}