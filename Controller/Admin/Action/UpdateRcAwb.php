<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\ReturnChallanRepository;

class UpdateRcAwb extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var ReturnChallanRepository
     */
    protected $rcRepo;

    public function __construct(
        Context $context,
        Logger $logger,
        ReturnChallanRepository $rcRepo
    ) {
        $this->logger = $logger;
        $this->rcRepo = $rcRepo;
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
            $rcId = $params['id'];
            unset($params['id']);
            $dcColl = $this->rcRepo->getById($rcId);
            $dcColl->addData($params)->save();
            $result =  [
                'success' => true,
                'msg' => 'AWB has been Updated.'
            ];         
        } catch (\Exception $e) {
            $this->logger->info('UpdateAwb admin => '. $e->getMessage());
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
