# Verification
Actual PHP 8.4 CLI results:
- admin.php: PASS — PHP syntax check
- common.php: PASS — PHP syntax check
- config.example.php: PASS — PHP syntax check
- display.php: PASS — PHP syntax check
- feed.php: PASS — PHP syntax check
- index.php: PASS — PHP syntax check
- photo.php: PASS — PHP syntax check

## Manual integration plan — NOT RUN
No MySQL server or PDO MySQL driver is available in the build environment. Run these in XAMPP and record actual outcomes.
- Upload two valid images; wall should show both for five seconds each.
- Return using same browser; upload another photo; previous photos should replay once.
- Try a renamed text file, oversized file, missing consent and six images; expect rejection.
- Upload from two browsers simultaneously; verify all entries appear in order without loss.
- Withdraw consent; verify images return 404 and queue entries disappear.
- Admin remove a photo; verify it no longer appears.
