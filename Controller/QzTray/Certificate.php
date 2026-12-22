<?php
declare(strict_types=1);

namespace Loom\VMS\Controller\QzTray;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;

class Certificate extends Action
{
    public function execute()
    {
        $file = BP . '/app/code/Loom/VMS/view/frontend/web/qztray/digital-certificate.txt';

        $content = file_get_contents($file);

        $result = $this->resultFactory->create(ResultFactory::TYPE_RAW);
        $result->setHeader('Content-Type', 'text/plain', true);
        $result->setContents($content);

        return $result;
    }
}