<?php

namespace Loom\VMS\Controller\Admin\Action;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\ItemActionRepository;
use ImageKit\ImageKit;
use Magento\Framework\Json\Helper\Data;

class GetClickHistory extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Loom\VMS\Logger\Logger
     */
    protected $logger;

    /**
     * @var ItemActionRepository
     */
    protected $itemActionRepo;

    /**
     * @var Data
     */
    protected $jsonHelper;


    public function __construct(
        Context $context,
        Logger $logger,
        ItemActionRepository $itemActionRepo,
        Data $jsonHelper
    ) {
        $this->logger = $logger;
        $this->itemActionRepo = $itemActionRepo;
        $this->jsonHelper = $jsonHelper;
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
            $id = $params['item_id'];
            $collection = $this->itemActionRepo->getByItemId($id)->getFirstItem();
            $result =  [
                'error' => true,
                'msg' => 'No record found.'
            ];
            $imgUrl = [];

            if($collection->getId()){
                $clickHistory = $collection->getClickHistory();
                if(!empty($clickHistory)){
                    $history = @unserialize($clickHistory);
                    $result =  [
                        'success' => true,
                        'item_id' => $collection->getItemId(),
                        'history' => $history
                    ];
                }               
            }
        } catch (\Exception $e) {
            $this->logger->info('get click history => '. $e->getMessage());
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
