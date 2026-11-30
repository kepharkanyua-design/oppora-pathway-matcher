@echo off
setlocal
echo Oppora temporary public demo tunnel
echo -----------------------------------
echo Ensure Apache is running with the dedicated Oppora VirtualHost on port 8080.
echo This exposes only the configured Oppora public document root, not XAMPP port 80.
echo Use test data only. Keep this window open while the public link is in use.
echo.
where cloudflared >nul 2>nul
if errorlevel 1 (
  echo cloudflared was not found in PATH.
  echo Install it using Cloudflare's official Windows instructions:
  echo https://developers.cloudflare.com/cloudflare-one/connections/connect-networks/downloads/
  echo Then reopen Command Prompt and run this file again.
  pause
  exit /b 1
)
echo Starting temporary public HTTPS link...
echo Press Ctrl+C to stop sharing.
cloudflared tunnel --url http://localhost:8080
endlocal
