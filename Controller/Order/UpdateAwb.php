<?php

namespace Loom\VMS\Controller\Order;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\DeliveryChallanRepository;

class UpdateAwb extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var DeliveryChallanRepository
     */
    protected $dcRepo;

    public function __construct(
        Context $context,
        Logger $logger,
        DeliveryChallanRepository $dcRepo
    ) {
        $this->logger = $logger;
        $this->dcRepo = $dcRepo;
        parent::__construct($context);
    }
    
    /**
     * Make Store and select Store
     *
     * @return json data
     */
    public function execute()
    {
        try {
            $params = $this->getRequest()->getParams(); 
            $dcId = $params['id'];
            $params['dispatch_date'] = date('Y-m-d H:i:s');
            unset($params['id']);
            $dcColl = $this->dcRepo->getById($dcId);
            $dcColl->addData($params)->save();
            $result =  [
                'success' => true,
                'msg' => 'AWB has been Updated.'
            ];         
        } catch (\Exception $e) {
            $this->logger->info('UpdateAwb vendor => '. $e->getMessage());
            $result =  [
                'error' => true,
                'msg' => $e->getMessage()
            ];
        }
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $resultJson->setData($result);
        return $resultJson;
    }
}
