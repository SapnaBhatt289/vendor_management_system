<?php
declare(strict_types=1);

namespace Loom\VMS\Controller\QzTray;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\Raw;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\Filesystem\DirectoryList;

class SignMessage extends Action
{
    /**
     * @var string
     */
    private $privateKeyFile;

    /**
     * @var string
     */
    private const PRIVATE_KEY_PASS = '';
    private $directoryList;
    public function __construct(
        Context $context,
        DirectoryList $directoryList
    ) {
        parent::__construct($context);
        $this->directoryList = $directoryList;
        $this->privateKeyFile = BP . '/pub/scripts/dispatch/signing/private-key.pem';
    }

    public function execute()
    {
        /** @var Raw $resultRaw */
        $resultRaw = $this->resultFactory->create(ResultFactory::TYPE_RAW);
        $resultRaw->setHeader('Content-Type', 'text/plain; charset=utf-8', true);

        $requestToSign = (string) $this->getRequest()->getParam('request', '');
        if ($requestToSign === '') {
            $this->getResponse()->setHttpResponseCode(400);
            $resultRaw->setContents('Missing request');
            return $resultRaw;
        }

        $privateKey = openssl_pkey_get_private('file://' . $this->privateKeyFile, self::PRIVATE_KEY_PASS);
        if (!$privateKey) {
            $this->getResponse()->setHttpResponseCode(500);
            $resultRaw->setContents('Unable to load private key');
            return $resultRaw;
        }

        $signature = '';
        if (!openssl_sign($requestToSign, $signature, $privateKey, 'sha512WithRSAEncryption')) {
            $this->getResponse()->setHttpResponseCode(500);
            $resultRaw->setContents('Signing failed');
            return $resultRaw;
        }

        $resultRaw->setContents(base64_encode($signature));
        return $resultRaw;
    }
}
