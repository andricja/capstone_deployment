<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveDeleteAuditLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'audit:remove-deletes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove all DELETE action entries from audit logs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('==================================================');
        $this->info('REMOVING DELETE ACTION AUDIT LOGS');
        $this->info('==================================================');
        $this->newLine();

        // Count DELETE action logs before deletion
        $deleteLogsCount = DB::table('audit_logs')
            ->where('action', 'DELETE')
            ->count();

        $this->info("Found {$deleteLogsCount} audit log entries with DELETE action");
        $this->newLine();

        if ($deleteLogsCount === 0) {
            $this->info('✅ No DELETE action logs found. Nothing to remove.');
            $this->info('==================================================');
            return 0;
        }

        // Show some examples
        $this->info('Examples of DELETE logs to be removed:');
        $this->line('------------------------------------------------------');

        $examples = DB::table('audit_logs')
            ->where('action', 'DELETE')
            ->join('users', 'audit_logs.user_id', '=', 'users.id')
            ->select('audit_logs.*', 'users.name as user_name', 'users.email as user_email')
            ->limit(5)
            ->get();

        foreach ($examples as $log) {
            $this->line("- {$log->user_name} ({$log->user_email})");
            $this->line("  Description: {$log->description}");
            $this->line("  Date: {$log->created_at}");
            $this->newLine();
        }

        if ($deleteLogsCount > 5) {
            $this->line("... and " . ($deleteLogsCount - 5) . " more");
            $this->newLine();
        }

        $this->line('------------------------------------------------------');
        $this->warn("⚠️  WARNING: This will permanently delete {$deleteLogsCount} audit log entries!");
        $this->line('------------------------------------------------------');

        // Confirm deletion
        if (!$this->confirm('Do you want to proceed with deletion?', true)) {
            $this->warn('Operation cancelled.');
            return 1;
        }

        // Perform the deletion
        try {
            $deleted = DB::table('audit_logs')
                ->where('action', 'DELETE')
                ->delete();
            
            $this->newLine();
            $this->info("✅ Successfully deleted {$deleted} audit log entries with DELETE action");
            
            // Show remaining logs count
            $remainingLogs = DB::table('audit_logs')->count();
            $this->newLine();
            $this->info("📊 Remaining audit logs: {$remainingLogs}");
            
        } catch (\Exception $e) {
            $this->newLine();
            $this->error("❌ Error deleting audit logs: {$e->getMessage()}");
            return 1;
        }

        $this->newLine();
        $this->info('==================================================');
        $this->info('AUDIT TRAIL CLEANUP COMPLETE');
        $this->info('==================================================');

        return 0;
    }
}
