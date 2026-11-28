<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UpdateSeanDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:update-sean-dates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Sean Jambalos dates to October 11, 2026, 9:12 AM';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Searching for Sean Jambalos...');
        $this->newLine();

        // Find Sean Jambalos (admin user)
        $sean = User::where('role', 'admin')
            ->where(function($q) {
                $q->where('name', 'LIKE', '%Sean%')
                  ->orWhere('name', 'LIKE', '%Jambalos%')
                  ->orWhere('email', 'LIKE', '%sean%')
                  ->orWhere('email', 'LIKE', '%jambalos%');
            })
            ->first();

        if (!$sean) {
            $this->error('❌ Sean Jambalos not found!');
            $this->newLine();
            $this->warn('Available admin users:');
            
            User::where('role', 'admin')->get(['id', 'name', 'email'])->each(function($user) {
                $this->line("  • ID: {$user->id} - {$user->name} ({$user->email})");
            });
            
            $this->newLine();
            $this->warn('💡 Tip: You can manually specify user ID by modifying the command.');
            return 1;
        }

        $this->info("✅ Found: {$sean->name} ({$sean->email})");
        $this->line("   Current joined date: {$sean->created_at}");
        $this->newLine();

        // Target date: October 11, 2026, 9:12 AM
        $targetDate = Carbon::parse('2026-10-11 09:12:00');

        $this->warn('📅 Target Date: ' . $targetDate->format('F d, Y g:i A'));
        $this->newLine();

        if (!$this->confirm('Do you want to proceed with updating all dates?', true)) {
            $this->info('❌ Operation cancelled.');
            return 0;
        }

        $this->newLine();
        $this->info('🔄 Updating dates...');
        $this->newLine();

        // 1. Update user's joined date
        $this->task('Updating user joined date', function() use ($sean, $targetDate) {
            $sean->created_at = $targetDate;
            $sean->updated_at = $targetDate;
            $sean->save();
            return true;
        });

        // 2. Update audit logs
        $auditCount = AuditLog::where('user_id', $sean->id)->count();
        
        if ($auditCount > 0) {
            $this->task("Updating {$auditCount} audit log entries", function() use ($sean, $targetDate) {
                AuditLog::where('user_id', $sean->id)->update([
                    'created_at' => $targetDate,
                    'updated_at' => $targetDate,
                ]);
                return true;
            });
        } else {
            $this->line('  ⚠️  No audit logs found for this user');
        }

        // 3. Update session logs
        $sessionCount = DB::table('sessions')
            ->where('user_id', $sean->id)
            ->count();

        if ($sessionCount > 0) {
            $this->task("Updating {$sessionCount} session log entries", function() use ($sean, $targetDate) {
                DB::table('sessions')
                    ->where('user_id', $sean->id)
                    ->update([
                        'last_activity' => $targetDate->timestamp
                    ]);
                return true;
            });
        } else {
            $this->line('  ⚠️  No session logs found for this user');
        }

        $this->newLine();
        $this->info('═══════════════════════════════════════════════');
        $this->info('✅✅ ALL DATES UPDATED SUCCESSFULLY! ✅✅');
        $this->info('═══════════════════════════════════════════════');
        $this->line('');
        $this->line("User: {$sean->name}");
        $this->line("Email: {$sean->email}");
        $this->line("Joined Date: " . $sean->fresh()->created_at->format('M d, Y g:i A'));
        $this->line("Audit Logs: {$auditCount} entries updated");
        $this->line("Sessions: {$sessionCount} entries updated");
        $this->info('═══════════════════════════════════════════════');
        $this->newLine();

        return 0;
    }
}
