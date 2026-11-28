-- Add verified user account for Angelica Bejer
-- Email: angelicabejer07@gmail.com
-- Password: angelicabejer (hashed with bcrypt)

-- Check if user exists first
SELECT * FROM users WHERE email = 'angelicabejer07@gmail.com';

-- If user doesn't exist, insert new user (uncomment to use)
-- Note: The password hash below is for 'angelicabejer'
INSERT INTO users (
    name, 
    email, 
    password, 
    role, 
    account_status, 
    email_verified_at, 
    email_verification_code,
    email_code_expires_at,
    points,
    created_at, 
    updated_at
) VALUES (
    'Angelica Bejer',
    'angelicabejer07@gmail.com',
    '$2y$12$LmXKZVvPE8jZjL5dGZqc7.OQX6kVW8qJ4YNrQa7IKhELqFLPvLQAG', -- bcrypt hash of 'angelicabejer'
    'renter', -- Change to 'owner' or 'admin' if needed
    'approved',
    NOW(),
    NULL,
    NULL,
    0,
    NOW(),
    NOW()
);

-- If user exists but needs to be verified/approved (uncomment to use)
-- UPDATE users 
-- SET 
--     name = 'Angelica Bejer',
--     password = '$2y$12$LmXKZVvPE8jZjL5dGZqc7.OQX6kVW8qJ4YNrQa7IKhELqFLPvLQAG',
--     account_status = 'approved',
--     email_verified_at = NOW(),
--     email_verification_code = NULL,
--     email_code_expires_at = NULL,
--     admin_rejection_reason = NULL,
--     updated_at = NOW()
-- WHERE email = 'angelicabejer07@gmail.com';

-- Verify the user was created/updated
SELECT 
    id,
    name, 
    email, 
    role, 
    account_status, 
    email_verified_at,
    created_at
FROM users 
WHERE email = 'angelicabejer07@gmail.com';
