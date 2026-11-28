# PowerShell script to commit and push equipment validity changes

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Commit & Push Equipment Validity" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Ensure we're in the root directory
Set-Location "C:\Users\seanj\Downloads\capstoneclone\capstone-main"

Write-Host "Current directory:" -ForegroundColor Yellow
Get-Location
Write-Host ""

# Add all equipment validity files
Write-Host "Adding files..." -ForegroundColor Green
git add capstone_backend/database/migrations/2026_10_15_130000_add_validity_period_to_equipment.php
git add capstone_backend/app/Models/Equipment.php
git add capstone_backend/app/Http/Controllers/Api/EquipmentController.php
git add capstone_backend/app/Console/Commands/DisableExpiredEquipment.php
git add capstone_backend/routes/console.php
git add frontend_capstone/src/pages/admin/AdminOwners.jsx
git add frontend_capstone/src/pages/owner/MyEquipment.jsx

Write-Host ""
Write-Host "Files staged:" -ForegroundColor Yellow
git status --short

Write-Host ""
Write-Host "Committing changes..." -ForegroundColor Green
git commit -m "Add equipment validity period and expiration tracking feature

- Backend: Add validity_period_years and approval_expires_at columns
- Backend: Add DisableExpiredEquipment command (runs daily)
- Backend: Update EquipmentController approve method to handle validity period
- Backend: Update Equipment model with validity helper methods
- Frontend Admin: Add Equipment Expiration tab with filtering
- Frontend Admin: Add validity period dropdown in approval modal
- Frontend Owner: Add Expiring Soon tab
- Frontend Owner: Show expiration info on equipment cards"

Write-Host ""
Write-Host "Pushing to GitHub..." -ForegroundColor Green
git push origin master

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "✅ Done!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host "1. SSH into production server" -ForegroundColor White
Write-Host "2. Run the deployment commands" -ForegroundColor White
Write-Host "3. Test on https://ferms.net" -ForegroundColor White
Write-Host ""
