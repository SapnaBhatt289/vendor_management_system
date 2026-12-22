<?php
namespace Loom\VMS\Controller\Adminhtml\Reallotment;

use Magento\Backend\App\Action\Context;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\ReallotmentPriorityFactory;
use Loom\VMS\Model\ResourceModel\ReallotmentPriority\CollectionFactory;

class Save extends \Magento\Backend\App\Action
{
    const ADMIN_RESOURCE = 'Loom_VMS::reallot_priority';

    protected $logger;
    protected $priorityFactory;
    protected $priorityCollFactory;
   
    public function __construct(
        Context $context,
        Logger $logger,
        ReallotmentPriorityFactory $priorityFactory,
        CollectionFactory $priorityCollFactory
    ){
        $this->logger = $logger;
        $this->priorityFactory = $priorityFactory;
        $this->priorityCollFactory = $priorityCollFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $params = $this->getRequest()->getParams();
        $id = 0;
        try{
            if($params){
                $generalDetails = $params['genera_details'];

                if(strtotime($generalDetails['schedule_date']) >= strtotime($generalDetails['expiry_date'])) {
                    $this->messageManager->addError(__('Sorry! The schedule date cannot be greater than the expiry date.'));
                    return $resultRedirect->setPath('*/*/');
                }

                if(isset($generalDetails['entity_id'])){
                    $id = $generalDetails['entity_id'];
                }
                
                // check entry for schedule date already exist
                $allItems = $this->priorityCollFactory->create();
                foreach ($allItems as $_item) {
                    if (strtotime($generalDetails['schedule_date']) >= strtotime($_item->getScheduleDate()) && strtotime($generalDetails['schedule_date']) <= strtotime($_item->getExpiryDate()) && $data['status'] != 0 && $_item->getId() != $id) {
                        $this->messageManager->addError(__('schedule range already exist for row id %1.', $_item->getId()));
                        return $resultRedirect->setPath('*/*/');
                    }
                }

                if($id){
                    $model = $this->priorityFactory->create()->load($id);
                    $this->saveData($model, $generalDetails, true);
                    $this->messageManager->addSuccess(__('Data updated successfully.'));
                } else {
                    $model = $this->priorityFactory->create();
                    $this->saveData($model, $generalDetails);
                    $this->messageManager->addSuccess(__('Data saved successfully.'));
                }                               
            }
        } catch(\Exception $e){
            $this->logger->info('save priority => '. $e->getMessage());
            $this->messageManager->addError($e->getMessage());
        }   
        return $resultRedirect->setPath('*/*/');   
    }

    /**
     * Insert Data in table function
     *
     * @param \Loom\VMS\Model\ReallotmentPriority $model
     * @param array $data
     * @return void
     */
    protected function saveData($model, $data, $update = false)
    {
        if($update){
            $model->addData($data);
        } else {
            $model->setData($data);
        }
        $model->save();
    }
}

