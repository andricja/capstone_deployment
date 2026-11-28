-- Remove all DELETE action entries from audit_logs table
-- This will clean up the Audit Trail by removing all "Deleted equipment" entries

-- First, check how many DELETE logs exist
SELECT 
    'Before Deletion' as status,
    COUNT(*) as delete_logs_count
FROM audit_logs 
WHERE action = 'DELETE';

-- Show total logs before
SELECT 
    'Total Logs Before' as status,
    COUNT(*) as total_count
FROM audit_logs;

-- Delete all DELETE action logs
DELETE FROM audit_logs 
WHERE action = 'DELETE';

-- Verify deletion - should return 0
SELECT 
    'After Deletion' as status,
    COUNT(*) as delete_logs_remaining
FROM audit_logs 
WHERE action = 'DELETE';

-- Show total logs after
SELECT 
    'Total Logs After' as status,
    COUNT(*) as total_count
FROM audit_logs;

-- Show breakdown by action type
SELECT 
    action,
    COUNT(*) as count
FROM audit_logs
GROUP BY action
ORDER BY count DESC;
