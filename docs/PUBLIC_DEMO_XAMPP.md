# Make an Oppora XAMPP demo publicly accessible

## Important distinction

`http://localhost/...` is not public. It resolves to the visitor's own computer. A public tunnel can temporarily forward internet traffic to your XAMPP installation, but your computer, Apache and MySQL must remain on and connected. For a permanent service, deploy to managed web hosting and connect a domain you own.

## Safer temporary demo: Cloudflare Quick Tunnel

This setup gives Oppora its own Apache port (`8080`) and exposes only the Oppora `public` folder through that port. It avoids forwarding XAMPP's normal port 80, which may also serve other `htdocs` folders or phpMyAdmin.

Quick Tunnels are public to anyone who has the generated URL; they do not
enforce an email allowlist. For restricted access, use a named tunnel and
create a Cloudflare Access application with an allow-only policy before
publishing its DNS route. Keep the two local origins separate:

- Oppora: `http://127.0.0.1:8080/`
- Ereteti: `http://127.0.0.1:8081/`

Both origins should remain bound to loopback. Do not route either tunnel to
Apache's general port 80 or to phpMyAdmin.

### 1. Confirm the local installation

1. Install Oppora under `C:\xampp\htdocs\oppora_project`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Confirm the local app works at `http://localhost/oppora_project/public/`.
4. Complete the Phase 1 manual checks and use test accounts/data only. Do not publish real student records in a demo.

### 2. Add a dedicated Apache listener

Open `C:\xampp\apache\conf\httpd.conf` as Administrator. Add this line once, near the existing `Listen 80` directive:

```apache
Listen 8080
```

Find the `Include conf/extra/httpd-vhosts.conf` line and make sure it is enabled (not preceded by `#`). Then open `C:\xampp\apache\conf\extra\httpd-vhosts.conf` and add:

```apache
<VirtualHost *:8080>
    ServerName localhost
    DocumentRoot "C:/xampp/htdocs/oppora_project/public"
    <Directory "C:/xampp/htdocs/oppora_project/public">
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Save both files and restart Apache. If Apache fails to start, undo the added `Listen 8080` and VirtualHost block, then check the Apache error log.

### 3. Test the dedicated local address

Open `http://localhost:8080/`. It should show the Oppora landing page directly. Confirm login, student pages, admin pages, uploaded-file downloads and CSS assets work on this address.

### 4. Start the temporary public tunnel

1. Install `cloudflared` for Windows from Cloudflare's official download page: https://developers.cloudflare.com/cloudflare-one/connections/connect-networks/downloads/
2. Open Command Prompt and run:

```bat
cloudflared tunnel --url http://localhost:8080
```

3. Keep that Command Prompt window open. Cloudflare prints a public HTTPS URL ending in `trycloudflare.com`. Share that URL with testers. Stop sharing by pressing `Ctrl+C`; the temporary address will stop working.

The generated Quick Tunnel address is random and temporary, not a short branded URL. Do not assume it will remain the same after restarting the tunnel.

## For a short permanent URL

Register a domain (for example, a domain you choose such as `oppora.co.ke`) and deploy Oppora to a properly secured hosting account, or configure a named Cloudflare Tunnel with that domain. This requires domain ownership, DNS configuration, production database credentials, HTTPS, backups, monitoring and a reviewed privacy notice. Do not use the XAMPP root MySQL account on a public server.

## Security checklist before sharing

- Use demo/test student accounts and fictional grades only.
- Use a strong unique administrator password; never share it with testers.
- Do not expose XAMPP's regular port 80, phpMyAdmin, or other local projects.
- Keep Apache, MySQL and Windows updated; stop the tunnel when the demo ends.
- The tunnel makes the app reachable; it does not turn a development prototype into a production-ready service.
- Review privacy, data retention, backups and applicable Kenyan data-protection obligations before collecting real student data.
