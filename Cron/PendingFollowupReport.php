<?php

namespace Loom\VMS\Cron;

use Magento\Framework\ObjectManagerInterface;
use Loom\VMS\Logger\Logger;

/**
 * Nightly pending followup report for the procurement module, sent to the admin once a day at
 * 11:30 PM IST (schedule 18:00 in etc/crontab.xml, read in the store timezone, UTC on live). The report itself is guarded once per day by
 * Classes\Login::claimDailyTask().
 */
class PendingFollowupReport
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

            $result = $this->objectManager->get(\Classes\Login::class)->runPendingFollowupReportMail();
            if ($result !== false) {
                $this->logger->info('PendingFollowupReport => ' . json_encode($result));
            }
        } catch (\Throwable $e) {
            $this->logger->info('PendingFollowupReport => ' . $e->getMessage());
        }
    }
}
