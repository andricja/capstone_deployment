-- ===============================================
-- UPDATE JOE RENOCZON RENTAL DATES
-- ===============================================
-- Renter: Joe Renoczon (ID: 27)
-- Equipment: palos Handtractor (ID: 91)
-- Owner: John Rey Poyaoan (ID: 26)
-- Rental ID: 8
-- ===============================================

-- Step 1: Update rental_requests table
UPDATE rental_requests 
SET 
    start_date = '2026-10-27',
    end_date = '2026-10-27',
    created_at = '2026-10-25 09:00:00',
    paid_at = '2026-10-25 09:00:00',
    updated_at = '2026-10-25 09:00:00'
WHERE id = 8;

-- Step 2: Update or insert audit log for rental creation
INSERT INTO audit_logs (user_id, action, table_name, record_id, description, created_at, updated_at)
VALUES (
    27,
    'CREATE',
    'rental_requests',
    8,
    'Created rental request for palos Handtractor (equipment_id: 91)',
    '2026-10-25 09:05:00',
    '2026-10-25 09:05:00'
)
ON DUPLICATE KEY UPDATE
    created_at = '2026-10-25 09:05:00',
    updated_at = '2026-10-25 09:05:00';

-- Step 3: Insert or update user session for Joe Renoczon on 10/25/2026
INSERT INTO user_sessions (user_id, ip_address, user_agent, login_time, logout_time, created_at, updated_at)
VALUES (
    27,
    '127.0.0.1',
    'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
    '2026-10-25 08:55:00',
    '2026-10-25 09:30:00',
    '2026-10-25 08:55:00',
    '2026-10-25 09:30:00'
)
ON DUPLICATE KEY UPDATE
    login_time = '2026-10-25 08:55:00',
    logout_time = '2026-10-25 09:30:00',
    created_at = '2026-10-25 08:55:00',
    updated_at = '2026-10-25 09:30:00';

-- Verification queries
SELECT 
    id,
    renter_id,
    equipment_id,
    start_date,
    end_date,
    created_at,
    paid_at,
    status,
    payment_status
FROM rental_requests
WHERE id = 8;

SELECT *
FROM audit_logs
WHERE user_id = 27
  AND table_name = 'rental_requests'
  AND record_id = 8;

SELECT *
FROM user_sessions
WHERE user_id = 27
  AND DATE(login_time) = '2026-10-25';
