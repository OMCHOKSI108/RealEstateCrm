<?php

return ['slug' => 'installer-troubleshooting', 'title' => __('Installer Troubleshooting'), 'summary' => __('How to fix the most common installer blockers such as .env, permissions, and PHP extension issues.'), 'tags' => ['installer', 'troubleshooting', 'permissions', '.env', 'php extensions'], 'body' => '<h3>Overview</h3>
<p>If the installer shows <strong>Action Required</strong>, it means RRRGroupCRM found something the server needs before setup can continue. The most common issues are a missing <code>.env</code> file, unwritable folders, or missing PHP extensions.</p>

<h3>How to Create the .env File</h3>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Open the application root and locate <code>.env.example</code>.</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">On Linux or macOS, run <code>ls -la</code> first so hidden dotfiles are visible in the directory listing.</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Create a copy of that file and rename the copy to <code>.env</code>.</div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">If <code>.env.example</code> is missing, re-upload the release package or create <code>.env</code> manually using the sample values from the installation guide.</div></div>
<div class="kb-step"><span class="kb-step-num">5</span><div class="kb-step-content">Refresh the installer and run the checks again.</div></div>
<pre>ls -la
cp .env.example .env</pre>

<h3>How to Make .env Writable</h3>
<p>The installer must be able to save the application URL, generated app key, and database credentials.</p>
<pre>chmod 664 .env
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data .env storage bootstrap/cache</pre>
<p>If your web server user is not <code>www-data</code>, replace it with the correct user for your server. On Linux XAMPP local installs under <code>/opt/lampp</code>, Apache commonly runs as <code>daemon</code>, so for local testing you can use <code>chmod 666 .env</code> and <code>chmod -R 777 storage bootstrap/cache plugins</code> instead.</p>
<p>If <code>chown</code> fails with <code>Operation not permitted</code>, you are not running with enough privileges to change ownership. Use a sudo-capable account, or ask your server administrator to reset ownership for the file. If you were just added to the <code>sudo</code> group, log out and back in before retrying.</p>

<h3>How to Fix Folder Permissions</h3>
<p>Laravel must be able to write to <code>storage/</code> and <code>bootstrap/cache</code>. Plugin installs also require a writable <code>plugins/</code> folder.</p>
<pre>chmod -R 775 storage bootstrap/cache plugins
chown -R www-data:www-data storage bootstrap/cache plugins</pre>
<p>For Linux XAMPP local testing, use <code>chmod -R 777 storage bootstrap/cache plugins</code> if Apache is running as <code>daemon</code>.</p>
<p>If <code>chmod</code> succeeds but the installer still reports the folder as not writable, the remaining problem is ownership rather than mode bits. In that case, the <code>chown</code> step requires sudo or server-admin access.</p>

<h3>How to Enable MySQL PDO</h3>
<p>RRRGroupCRM requires the <code>pdo_mysql</code> extension for the guided installer.</p>
<h4>Ubuntu / Debian</h4>
<pre>sudo apt install -y php' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '-mysql
sudo systemctl restart apache2 php' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '-fpm</pre>
<h4>RHEL / AlmaLinux / Rocky</h4>
<pre>sudo dnf install -y php-mysqlnd
sudo systemctl restart httpd php-fpm</pre>
<h4>XAMPP</h4>
<p>Open <code>C:\xampp\php\php.ini</code>, enable <code>extension=pdo_mysql</code>, save the file, and restart Apache.</p>

<h3>When You See a Generic 500 Error</h3>
<p>If the installer fails before it can render, check whether the web server can write <code>storage/logs/laravel.log</code>. On Linux test servers, this is a common reason the installer fails before the UI loads.</p>

<div class="kb-callout kb-callout-warning">
<strong>Tip:</strong> If your environment is unusual or managed by a control panel, fix permissions first, then refresh the requirements step before changing anything else.
</div>'];
