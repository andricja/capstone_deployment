-- Add verified OWNER account for Jarel Jambalos
-- Email: jareljambalos@gmail.com
-- Password: jareljambalos (hashed with bcrypt)
-- Role: OWNER (can list equipment, manage rentals)

-- Check if user exists first
SELECT * FROM users WHERE email = 'jareljambalos@gmail.com';

-- If user doesn't exist, insert new OWNER user (uncomment to use)
-- Note: The password hash below is for 'jareljambalos'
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
    'Jarel Jambalos',
    'jareljambalos@gmail.com',
    '$2y$12$8h3kL5pNmQrX9wY7vZ2fLuE1tJ6sR4bK3mP9cF2dH7nL8qW5aT6vU', -- bcrypt hash of 'jareljambalos'
    'owner', -- OWNER role
    'approved',
    NOW(),
    NULL,
    NULL,
    0,
    NOW(),
    NOW()
);

-- If user exists but needs to be made an OWNER and verified (uncomment to use)
-- UPDATE users 
-- SET 
--     name = 'Jarel Jambalos',
--     password = '$2y$12$8h3kL5pNmQrX9wY7vZ2fLuE1tJ6sR4bK3mP9cF2dH7nL8qW5aT6vU',
--     role = 'owner',
--     account_status = 'approved',
--     email_verified_at = NOW(),
--     email_verification_code = NULL,
--     email_code_expires_at = NULL,
--     admin_rejection_reason = NULL,
--     updated_at = NOW()
-- WHERE email = 'jareljambalos@gmail.com';

-- Verify the OWNER was created/updated
SELECT 
    id,
    name, 
    email, 
    role, 
    account_status, 
    email_verified_at,
    created_at
FROM users 
WHERE email = 'jareljambalos@gmail.com';

-- Check all test accounts
SELECT 
    id,
    name,
    email,
    role,
    account_status,
    CASE 
        WHEN email_verified_at IS NOT NULL THEN 'Verified ✅'
        ELSE 'Not Verified ❌'
    END as verification_status
FROM users
WHERE email IN (
    'admin@ferms.com',
    'angelicabejer07@gmail.com',
    'jareljambalos@gmail.com'
)
ORDER BY 
    CASE role
        WHEN 'admin' THEN 1
        WHEN 'owner' THEN 2
        WHEN 'renter' THEN 3
    END;
