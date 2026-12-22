<?php
namespace Loom\VMS\Model\Session;

use Magento\Framework\Session\Storage as CoreStorage;

class Storage extends CoreStorage
{
    public function __construct(
        $namespace = 'vendor_session',
        array $data = []
    ) {
        parent::__construct($namespace, $data);
    }
}
