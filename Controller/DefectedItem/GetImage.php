<?php

namespace Loom\VMS\Controller\DefectedItem;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Loom\VMS\Logger\Logger;
use Loom\VMS\Model\Repository\ItemActionRepository;
use ImageKit\ImageKit;
use Magento\Framework\Json\Helper\Data;

class GetImage extends \Magento\Framework\App\Action\Action
{
    protected const IMAGE_KIT_URL = 'https://ik.imagekit.io/theloomdev/';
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
            $itemId = $params['item_id'];
            $collection = $this->itemActionRepo->getByItemId($itemId);
            $result =  [
                'error' => true,
                'msg' => 'No record found.'
            ];
            $imgUrl = [];
            $imageKit = new ImageKit(
                "20/PsssUQ5d7f2Hx2w65FqLNLjs=", 
                "MI4B2az/oQ/eQiJWIfsdQ21GWr4=",
                "https://ik.imagekit.io/theloomdev"
            );
            foreach($collection as $item){
                if($item->getId() && $item->getOrderId()){
                    $defectedImgArr = $item->getDefectedImages();
                    if(!empty($defectedImgArr)){
                        $defectedImg = $this->jsonHelper->jsonDecode($defectedImgArr);
                        foreach($defectedImg as $img){
                            $fileId = $img['file_id'];
                            $imageURL = '';
                            $getFileDetails = $imageKit->getDetails($fileId);
                            if($getFileDetails->result != null){
                                $fileName = $img['file_name'];
                                $imageURL = $imageKit->url([
                                    'path' => '/defected-item/'.$fileName,
                                    'transformation' => [
                                        [
                                            'height' => '700',
                                            'width' => '597',
                                            'cm' => 'pad_resize',
                                            'bg' => 'F3F3F3'
                                        ]
                                    ]
                                ]);
                            }      
                            if($imageURL){
                                $imgUrl[] = $imageURL;
                            }                                         
                        }
                        $result =  [
                            'success' => true,
                            'images' => $imgUrl
                        ];
                    }               
                }
            }
            
        } catch (\Exception $e) {
            $this->logger->info('get image of item => '. $e->getMessage());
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
