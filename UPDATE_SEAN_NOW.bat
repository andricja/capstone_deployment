@echo off
echo ================================================================
echo   Update Sean Jambalos Dates
echo   Target: October 11, 2026, 9:12 AM
echo ================================================================
echo.
echo Starting update...
echo.
echo Current directory: %CD%
echo Script location: %~dp0
echo.

if exist "%~dp0capstone_backend" (
    cd /d "%~dp0capstone_backend"
    echo Changed to: %CD%
) else (
    echo ERROR: capstone_backend folder not found!
    echo Please run this from the project root directory
    echo.
    pause
    exit /b 1
)

echo.

php -r "require 'vendor/autoload.php'; $app = require_once 'bootstrap/app.php'; $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class); $kernel->bootstrap(); use App\Models\User; use App\Models\AuditLog; use Illuminate\Support\Facades\DB; use Carbon\Carbon; $sean = User::where('role', 'admin')->where(function($q) { $q->where('name', 'LIKE', '%%Sean%%')->orWhere('name', 'LIKE', '%%Jambalos%%')->orWhere('email', 'LIKE', '%%sean%%')->orWhere('email', 'LIKE', '%%jambalos%%'); })->first(); if (!$sean) { echo \"ERROR: Sean Jambalos not found!\n\"; User::where('role', 'admin')->get(['id', 'name', 'email'])->each(function($u) { echo \"  - {$u->name} ({$u->email})\n\"; }); exit(1); } $targetDate = Carbon::parse('2026-10-11 09:12:00'); echo \"Found: {$sean->name} ({$sean->email})\n\"; echo \"Current date: {$sean->created_at}\n\n\"; $sean->created_at = $targetDate; $sean->updated_at = $targetDate; $sean->save(); echo \"User updated: OK\n\"; $auditCount = AuditLog::where('user_id', $sean->id)->count(); if ($auditCount > 0) { AuditLog::where('user_id', $sean->id)->update(['created_at' => $targetDate, 'updated_at' => $targetDate]); echo \"Audit logs updated: {$auditCount} entries\n\"; } $sessionCount = DB::table('sessions')->where('user_id', $sean->id)->count(); if ($sessionCount > 0) { DB::table('sessions')->where('user_id', $sean->id)->update(['last_activity' => $targetDate->timestamp]); echo \"Sessions updated: {$sessionCount} entries\n\"; } echo \"\\n===============================================\n\"; echo \"SUCCESS! All dates updated to Oct 11, 2026, 9:12 AM\n\"; echo \"===============================================\n\"; echo \"User: {$sean->name}\n\"; echo \"Joined: \" . $sean->fresh()->created_at->format('M d, Y g:i A') . \"\n\"; echo \"Audit Logs: {$auditCount} entries\n\"; echo \"Sessions: {$sessionCount} entries\n\"; echo \"===============================================\n\";"

echo.
echo.
echo Done! Press any key to exit...
pause > nul
