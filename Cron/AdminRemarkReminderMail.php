<?php

namespace Loom\VMS\Cron;

use Magento\Framework\ObjectManagerInterface;
use Loom\VMS\Logger\Logger;

/**
 * Admin remark reminder emails of the procurement module, sent at 4:30 AM IST on the reminder date
 * (Procurement / Processing Report, Admin Remarks with Merchant / Doer ticked).
 *
 * Runs once a day (schedule 23:00 in etc/crontab.xml, read in the store timezone, UTC on live). Guarded once per day by
 * Classes\Login::claimDailyTask(), and each remark is emailed once (email_sent_at).
 */
class AdminRemarkReminderMail
{
    /**
     * @var ObjectManagerInterface
     */
    protected $objectManager;

    /**
     * @var Logger
     */
    protected $logger;

    public function __construct(
        ObjectManagerInterface $objectManager,
        Logger $logger
    ) {
        $this->objectManager = $objectManager;
        $this->logger = $logger;
    }

    public function execute()
    {
        try {
            // The procurement module's classes live under pub/scripts and are not autoloaded.
            require_once BP . '/pub/scripts/procurement/classes/Login.php';

            $result = $this->objectManager->get(\Classes\Login::class)->runAdminRemarkReminderMail();
            if ($result !== false) {
                $this->logger->info('AdminRemarkReminderMail => ' . json_encode($result));
            }
        } catch (\Throwable $e) {
            $this->logger->info('AdminRemarkReminderMail => ' . $e->getMessage());
        }
    }
}
