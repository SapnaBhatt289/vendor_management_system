<?php
namespace Loom\VMS\Mail\Template;

use Magento\Framework\Mail\EmailMessageInterfaceFactory;
use Magento\Framework\Mail\MimeInterface;
use Magento\Framework\Mail\MimeMessageInterfaceFactory;
use Magento\Framework\Mail\MimePartInterfaceFactory;
use Magento\Framework\Mail\Template\TransportBuilder as MagentoTransportBuilder;

/**
 * TransportBuilder with file attachment support (Magento 2.4.x).
 *
 * Usage:
 *   $builder->setTemplateIdentifier(...)->...->addAttachment($csv, 'file.csv', 'text/csv')->getTransport();
 */
class TransportBuilder extends MagentoTransportBuilder
{
    /**
     * @var array
     */
    private $attachments = [];

    /**
     * Add a file attachment to the next message
     *
     * @param string $content  raw file content
     * @param string $fileName file name shown in the email
     * @param string $mimeType e.g. text/csv, application/pdf
     * @return $this
     */
    public function addAttachment($content, $fileName, $mimeType = 'application/octet-stream')
    {
        $this->attachments[] = [
            'content' => $content,
            'fileName' => $fileName,
            'type' => $mimeType,
        ];
        return $this;
    }

    /**
     * Build the message as usual, then rebuild it with the attachments added as extra MIME parts
     *
     * @return $this
     */
    protected function prepareMessage()
    {
        parent::prepareMessage();

        if (empty($this->attachments)) {
            return $this;
        }

        $mimePartFactory = $this->objectManager->get(MimePartInterfaceFactory::class);
        $mimeMessageFactory = $this->objectManager->get(MimeMessageInterfaceFactory::class);
        $emailMessageFactory = $this->objectManager->get(EmailMessageInterfaceFactory::class);

        $parts = $this->message->getMessageBody()->getParts();
        foreach ($this->attachments as $attachment) {
            $parts[] = $mimePartFactory->create([
                'content' => $attachment['content'],
                'type' => $attachment['type'],
                'fileName' => $attachment['fileName'],
                'disposition' => MimeInterface::DISPOSITION_ATTACHMENT,
                'encoding' => MimeInterface::ENCODING_BASE64,
            ]);
        }

        $this->message = $emailMessageFactory->create([
            'body' => $mimeMessageFactory->create(['parts' => $parts]),
            'to' => $this->message->getTo(),
            'from' => $this->message->getFrom(),
            'cc' => $this->message->getCc(),
            'bcc' => $this->message->getBcc(),
            'replyTo' => $this->message->getReplyTo(),
            'sender' => $this->message->getSender(),
            'subject' => $this->message->getSubject(),
            'encoding' => $this->message->getEncoding(),
        ]);

        return $this;
    }

    /**
     * Clear attachments together with the rest of the builder state
     *
     * @return $this
     */
    protected function reset()
    {
        $this->attachments = [];
        return parent::reset();
    }
}
