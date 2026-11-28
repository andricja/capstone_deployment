-- Update dates for Sean Jambalos
-- Target Date: October 11, 2026, 9:12 AM (2026-10-11 09:12:00)
-- This will update:
-- 1. User account created_at (joined date)
-- 2. All audit log entries
-- 3. All session log entries

-- First, find Sean Jambalos user ID
SELECT 
    id, 
    name, 
    email, 
    role, 
    created_at as current_joined_date,
    updated_at
FROM users 
WHERE name LIKE '%Sean%' OR name LIKE '%Jambalos%' OR email LIKE '%sean%' OR email LIKE '%jambalos%'
ORDER BY created_at DESC;

-- ============================================================
-- STEP 1: Update User's Joined Date (created_at)
-- ============================================================

-- Update Sean Jambalos user account joined date to Oct 11, 2026, 9:12 AM
UPDATE users 
SET 
    created_at = '2026-10-11 09:12:00',
    updated_at = '2026-10-11 09:12:00'
WHERE 
    (name LIKE '%Sean%Jambalos%' 
     OR name LIKE '%Jambalos%Sean%'
     OR email LIKE '%sean%jambalos%'
     OR email LIKE '%jambalos%sean%')
    AND role = 'admin'; -- Assuming Sean is an admin

-- Verify user update
SELECT 
    id, 
    name, 
    email, 
    role, 
    created_at as joined_date,
    updated_at
FROM users 
WHERE name LIKE '%Sean%' OR name LIKE '%Jambalos%'
ORDER BY created_at DESC;

-- ============================================================
-- STEP 2: Update Audit Trail Logs
-- ============================================================

-- Get Sean's user ID first (replace 1 with actual ID from query above)
SET @sean_user_id = (
    SELECT id FROM users 
    WHERE (name LIKE '%Sean%Jambalos%' OR email LIKE '%sean%jambalos%')
    AND role = 'admin'
    LIMIT 1
);

-- Show current audit logs for Sean
SELECT 
    id,
    user_id,
    action,
    description,
    created_at,
    updated_at
FROM audit_logs
WHERE user_id = @sean_user_id
ORDER BY created_at DESC
LIMIT 20;

-- Update all audit logs for Sean to Oct 11, 2026, 9:12 AM
UPDATE audit_logs 
SET 
    created_at = '2026-10-11 09:12:00',
    updated_at = '2026-10-11 09:12:00'
WHERE user_id = @sean_user_id;

-- If you want to stagger the times (e.g., first action at 9:12, second at 9:13, etc.)
-- Use this instead:
-- UPDATE audit_logs 
-- SET 
--     created_at = DATE_ADD('2026-10-11 09:12:00', INTERVAL ROW_NUMBER() OVER (ORDER BY id) MINUTE),
--     updated_at = DATE_ADD('2026-10-11 09:12:00', INTERVAL ROW_NUMBER() OVER (ORDER BY id) MINUTE)
-- WHERE user_id = @sean_user_id;

-- Verify audit log updates
SELECT 
    id,
    user_id,
    action,
    description,
    created_at as audit_date,
    updated_at
FROM audit_logs
WHERE user_id = @sean_user_id
ORDER BY created_at DESC
LIMIT 20;

-- ============================================================
-- STEP 3: Update Session Logs
-- ============================================================

-- Show current sessions for Sean
SELECT 
    id,
    user_id,
    ip_address,
    user_agent,
    last_activity,
    created_at
FROM sessions
WHERE user_id = @sean_user_id
ORDER BY last_activity DESC
LIMIT 10;

-- Update session logs for Sean to Oct 11, 2026, 9:12 AM
UPDATE sessions 
SET 
    last_activity = UNIX_TIMESTAMP('2026-10-11 09:12:00')
WHERE user_id = @sean_user_id;

-- Verify session updates
SELECT 
    id,
    user_id,
    ip_address,
    FROM_UNIXTIME(last_activity) as last_activity_date,
    user_agent
FROM sessions
WHERE user_id = @sean_user_id
ORDER BY last_activity DESC
LIMIT 10;

-- ============================================================
-- SUMMARY: Verify All Changes
-- ============================================================

SELECT 
    'User Account' as table_name,
    COUNT(*) as records_updated,
    MIN(created_at) as earliest_date,
    MAX(created_at) as latest_date
FROM users
WHERE (name LIKE '%Sean%Jambalos%' OR email LIKE '%sean%jambalos%')

UNION ALL

SELECT 
    'Audit Logs' as table_name,
    COUNT(*) as records_updated,
    MIN(created_at) as earliest_date,
    MAX(created_at) as latest_date
FROM audit_logs
WHERE user_id = @sean_user_id

UNION ALL

SELECT 
    'Session Logs' as table_name,
    COUNT(*) as records_updated,
    FROM_UNIXTIME(MIN(last_activity)) as earliest_date,
    FROM_UNIXTIME(MAX(last_activity)) as latest_date
FROM sessions
WHERE user_id = @sean_user_id;

-- ============================================================
-- OPTIONAL: If you need to find Sean by different criteria
-- ============================================================

-- Find all admin users to identify Sean
SELECT 
    id, 
    name, 
    email, 
    role, 
    created_at,
    updated_at
FROM users 
WHERE role = 'admin'
ORDER BY created_at DESC;

-- Find audit logs for admin actions
SELECT DISTINCT
    u.id,
    u.name,
    u.email,
    COUNT(al.id) as audit_log_count,
    MIN(al.created_at) as first_log,
    MAX(al.created_at) as last_log
FROM users u
LEFT JOIN audit_logs al ON u.id = al.user_id
WHERE u.role = 'admin'
GROUP BY u.id, u.name, u.email
ORDER BY audit_log_count DESC;
