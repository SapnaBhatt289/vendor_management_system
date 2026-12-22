<?php
namespace Loom\VMS\Helper;

use Magento\Framework\App\Helper\Context;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Framework\Escaper;
use Magento\Framework\Mail\Template\TransportBuilder;

class Email extends \Magento\Framework\App\Helper\AbstractHelper
{
    public const VENDOR_STATEMENT_TEMPLATE = 'vendor_statement_template';
    public const VENDOR_REGISTER_TEMPLATE = 'vendor_register_template';
    public const VENDOR_INDENT_TEMPLATE = 'vendor_indent_template';
    public const VENDOR_ITEM_NOT_RECEIVED = 'vendor_item_not_received';
    public const REALLOT_ITEM_TEMPLATE = 'reallot_item_template';
    public const VENDOR_PAYOUT_TEMPLATE = 'vendor_payout_template';

    // <!-- dispatch module email template -->
    public const PENDING_AWB_TEMPLATE = 'pending_awb_template';

//     // procurement module email template
//     public const PROCUREMENT_FOLLOWUP_TEMPLATE = 'procurement_followup_template';

    // procurement module: daily doer reminder and merchant delayed task emails
    public const PROCUREMENT_TASK_TEMPLATE = 'procurement_task_template';

    // procurement module: admin remark reminder (4:30 AM IST on the reminder date)
    public const PROCUREMENT_ADMIN_REMARK_REMINDER_TEMPLATE = 'procurement_admin_remark_reminder_template';

    
    protected $inlineTranslation;
    protected $escaper;
    protected $transportBuilder;
    private $scopeConfigInterface;
    protected $logger;

    /**
     * Construct function
     *
     * @param Context $context
     * @param StateInterface $inlineTranslation
     * @param Escaper $escaper
     * @param TransportBuilder $transportBuilder
     * @param \Loom\VMS\Logger\Logger $logger
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfigInterface
     */
    public function __construct(
        Context $context,
        StateInterface $inlineTranslation,
        Escaper $escaper,
        TransportBuilder $transportBuilder,
        \Loom\VMS\Logger\Logger $logger,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfigInterface
    ) {
        parent::__construct($context);
        $this->inlineTranslation = $inlineTranslation;
        $this->escaper = $escaper;
        $this->transportBuilder = $transportBuilder;
        $this->logger = $logger;
        $this->scopeConfigInterface = $scopeConfigInterface;
    }

    /**
     * Send email to aman sir for delete SS
     *
     * @param array $templateVar
     * @return void
     */
    public function sendEmailForVendorSalesStatement($templateVar)
    {
        try {
            $toEmail = 'aman@theloom.in';
            $this->inlineTranslation->suspend();
            $sender = $this->getSenderEmail();
            $transport = $this->transportBuilder
                ->setTemplateIdentifier(self::VENDOR_STATEMENT_TEMPLATE)
                ->setTemplateOptions(
                    [
                        'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                        'store' => \Magento\Store\Model\Store::DEFAULT_STORE_ID,
                    ]
                )
                ->setTemplateVars($templateVar)
                ->setFrom($sender)
                ->addTo($toEmail)
                ->getTransport();
            $transport->sendMessage();
            $this->inlineTranslation->resume();
        } catch (\Exception $e) {
            $this->logger->info('sendEmailForAssignRewardsPoints =>'. $e->getMessage());
        }
    }

     /**
     * Send email to aman sir for new vendor registration
     *
     * @param array $templateVar
     * @return void
     */
    public function sendEmailForVendorRegistration($templateVar)
    {
        try {
            $vendorEmailsRaw = explode(',', $templateVar['email']);
            $vendorEmail = array_map('trim', $vendorEmailsRaw);
            $ccEmails = ['aman@theloom.in', 'teena@theloom.in', 'accounts@theloom.in'];
                       
            $this->inlineTranslation->suspend();
            $sender = $this->getSenderEmail();
            $transport = $this->transportBuilder
                ->setTemplateIdentifier(self::VENDOR_REGISTER_TEMPLATE)
                ->setTemplateOptions(
                    [
                        'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                        'store' => \Magento\Store\Model\Store::DEFAULT_STORE_ID,
                    ]
                )
                ->setTemplateVars($templateVar)
                ->setFrom($sender)
                ->setReplyTo('order.mgt@theloom.in')
                ->addTo($vendorEmail)
                ->addCc($ccEmails)
                ->getTransport();
            $transport->sendMessage();
            $this->inlineTranslation->resume();
        } catch (\Exception $e) {
            $this->logger->info('sendEmailForVendorRegistration =>'. $e->getMessage());
        }
    }

     /**
     * Send email to aman sir for new vendor registration
     *
     * @param array $templateVar
     * @return void
     */
    public function sendEmailForIndentChange($templateVar)
    {
        try {
            $toEmail = 'aman@theloom.in';
            $this->inlineTranslation->suspend();
            $sender = $this->getSenderEmail();
            $transport = $this->transportBuilder
                ->setTemplateIdentifier(self::VENDOR_INDENT_TEMPLATE)
                ->setTemplateOptions(
                    [
                        'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                        'store' => \Magento\Store\Model\Store::DEFAULT_STORE_ID,
                    ]
                )
                ->setTemplateVars($templateVar)
                ->setFrom($sender)
                ->addTo($toEmail)
                ->getTransport();
            $transport->sendMessage();
            $this->inlineTranslation->resume();
        } catch (\Exception $e) {
            $this->logger->info('sendEmailForIndentChange =>'. $e->getMessage());
        }
    }

    public function sendEmailToVendorForItem($templateVar, $vendorEmail)
    {
        try {
            // $ccEmails = ['aman@theloom.in', 'teena@theloom.in', 'accounts@theloom.in'];
                       
            $this->inlineTranslation->suspend();
            $sender = $this->getSenderEmail();
            $transport = $this->transportBuilder
                ->setTemplateIdentifier(self::VENDOR_ITEM_NOT_RECEIVED)
                ->setTemplateOptions(
                    [
                        'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                        'store' => \Magento\Store\Model\Store::DEFAULT_STORE_ID,
                    ]
                )
                ->setTemplateVars($templateVar)
                ->setFrom($sender)
                ->setReplyTo('order.mgt@theloom.in')
                ->addTo($vendorEmail)
                // ->addCc($ccEmails)
                ->getTransport();
            $transport->sendMessage();
            $this->inlineTranslation->resume();
        } catch (\Exception $e) {
            $this->logger->info('sendEmailToVendorForItem =>'. $e->getMessage());
        }
    }

    /**
     * Send reallot item email function
     *
     * @param array $templateVar
     * @return void
     */
    public function sendReallotItemMail($templateVar)
    {
        try {
            $toEmail = 'aman@theloom.in';
            $this->inlineTranslation->suspend();
            $sender = $this->getSenderEmail();
            $transport = $this->transportBuilder
                ->setTemplateIdentifier(self::REALLOT_ITEM_TEMPLATE)
                ->setTemplateOptions(
                    [
                        'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                        'store' => \Magento\Store\Model\Store::DEFAULT_STORE_ID,
                    ]
                )
                ->setTemplateVars($templateVar)
                ->setFrom($sender)
                ->addTo($toEmail)
                ->getTransport();
            $transport->sendMessage();
            $this->inlineTranslation->resume();
        } catch (\Exception $e) {
            $this->logger->info('sendReallotItemMail =>'. $e->getMessage());
        }
    }

    public function sendEmailForPendingAWB($templateVar)
    {
        try {
            $toEmail = 'dispatch@theloom.in';
            $ccEmail = ['aman@theloom.in', 'sapana.tech@theloom.in'];
            $this->inlineTranslation->suspend();
            $sender = $this->getSenderEmail();
            $transport = $this->transportBuilder
                ->setTemplateIdentifier(self::PENDING_AWB_TEMPLATE)
                ->setTemplateOptions(
                    [
                        'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                        'store' => \Magento\Store\Model\Store::DEFAULT_STORE_ID,
                    ]
                )
                ->setTemplateVars($templateVar)
                ->setFrom($sender)
                ->addTo($toEmail)
                ->addCc($ccEmail)
                ->getTransport();
            $transport->sendMessage();
            $this->inlineTranslation->resume();
        } catch (\Exception $e) {
            $this->logger->info('sendEmailForPendingAWB =>'. $e->getMessage());
        }
    }
    /**
     * Get sender details function
     *
     * @return array
     */
    protected function getSenderEmail()
    {
        $senderName = $this->scopeConfigInterface->getValue('trans_email/ident_support/name', \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
        $senderEmail = $this->scopeConfigInterface->getValue('trans_email/ident_support/email', \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
        $sender = ['name' => $senderName,'email' => $senderEmail];
        return $sender;
    }

    /**
     * Send a procurement + processing task email (doer reminder, merchant delayed tasks)
     *
     * @param string $toEmail
     * @param array $ccEmails
     * @param array $templateVar
     * @return bool
     */
    public function sendProcurementTaskEmail($toEmail, array $ccEmails, $templateVar)
    {
        try {
            $this->inlineTranslation->suspend();
            $sender = $this->getSenderEmail();
            $this->transportBuilder
                ->setTemplateIdentifier(self::PROCUREMENT_TASK_TEMPLATE)
                ->setTemplateOptions(
                    [
                        'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                        'store' => \Magento\Store\Model\Store::DEFAULT_STORE_ID,
                    ]
                )
                ->setTemplateVars($templateVar)
                ->setFrom($sender)
                ->addTo($toEmail);
            if (!empty($ccEmails)) {
                $this->transportBuilder->addCc($ccEmails);
            }
            $transport = $this->transportBuilder->getTransport();
            $transport->sendMessage();
            return true;
        } catch (\Exception $e) {
            $this->logger->info('sendProcurementTaskEmail => ' . $toEmail . ' => ' . $e->getMessage());
            return false;
        } finally {
            $this->inlineTranslation->resume();
        }
    }

    /**
     * Send an admin remark reminder email (procurement / processing report) to the merchant and / or
     * doer the admin ticked, CC the admin.
     *
     * @param array $toEmails
     * @param array $ccEmails
     * @param array $templateVar subject, recipient_name, context, remark, reminder_date, remark_by, report_name
     * @return bool
     */
    public function sendAdminRemarkReminderEmail(array $toEmails, array $ccEmails, $templateVar)
    {
        try {
            $this->inlineTranslation->suspend();
            $this->transportBuilder
                ->setTemplateIdentifier(self::PROCUREMENT_ADMIN_REMARK_REMINDER_TEMPLATE)
                ->setTemplateOptions(
                    [
                        'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                        'store' => \Magento\Store\Model\Store::DEFAULT_STORE_ID,
                    ]
                )
                ->setTemplateVars($templateVar)
                ->setFrom($this->getSenderEmail())
                ->addTo($toEmails);
            if (!empty($ccEmails)) {
                $this->transportBuilder->addCc($ccEmails);
            }
            $this->transportBuilder->getTransport()->sendMessage();
            return true;
        } catch (\Exception $e) {
            $this->logger->info('sendAdminRemarkReminderEmail => ' . implode(',', $toEmails) . ' => ' . $e->getMessage());
            return false;
        } finally {
            $this->inlineTranslation->resume();
        }
    }

    public function sendVendorPayoutEmail($templateVariable)
    {
        try {
            $ccEmails = ['accounts@theloom.in'];
            $from = ['name' => 'Sapana Tech','email' => 'sapana.tech@theloom.in'];
            $to = 'aman@theloom.in';
            $this->inlineTranslation->suspend();
            $csvContent = $this->buildPayoutCsv($templateVariable['templateVariable'] ?? []);
            $csvFileName = 'vendor_payout_' . ($templateVariable['currentDate'] ?? date('Y-m-d')) . '.csv';
            // fetched here (not constructor-injected) so no setup:di:compile is needed
            $attachmentTransportBuilder = \Magento\Framework\App\ObjectManager::getInstance()
                ->create(\Loom\VMS\Mail\Template\TransportBuilder::class);
            $transport = $attachmentTransportBuilder
                ->setTemplateIdentifier(self::VENDOR_PAYOUT_TEMPLATE)
                ->setTemplateOptions(
                    [
                        'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                        'store' => \Magento\Store\Model\Store::DEFAULT_STORE_ID,
                    ]
                )
                ->setTemplateVars($templateVariable)
                ->setFrom($from)
                ->addTo($to)
                ->addCc($ccEmails)
                ->addAttachment($csvContent, $csvFileName, 'text/csv')
                ->getTransport();
            $transport->sendMessage();
            return true;
        } catch (\Exception $e) {
            $this->logger->info('sendVendorPayoutEmail => '. $e->getMessage());
            return false;
        } finally {
            $this->inlineTranslation->resume();
        }
    }

    /**
     * Build CSV content from payout rows (header = keys of the first row)
     *
     * @param array $rows
     * @return string
     */
    protected function buildPayoutCsv(array $rows)
    {
        $headers = [
            'Amount', 'Bank_Code_Indicator', 'Debit_Narration', 'Beneficiary_Name',
            'Beneficiary_Bank', 'IFSCCode', 'Beneficiary_Acc_No'
        ];
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers);
        foreach ($rows as $row) {
            $line = [];
            foreach ($headers as $key) {
                $line[] = $row[$key] ?? '';
            }
            fputcsv($handle, $line);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);
        return $csv;
    }
}
