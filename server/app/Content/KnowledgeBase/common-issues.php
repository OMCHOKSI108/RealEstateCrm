<?php

return ['slug' => 'common-issues', 'title' => __('Common Issues & Solutions'), 'summary' => __('Fixes for common error messages and problems you may encounter.'), 'tags' => ['FAQ', 'troubleshooting', 'errors', 'help', '419', '403', '500'], 'body' => '<h3>419 &mdash; Page Expired</h3>
<p><strong>Cause:</strong> Your session timed out or the CSRF token expired (usually from leaving a form open too long).</p>
<p><strong>Fix:</strong> Refresh the page and try again. If it persists, log out and log back in.</p>

<h3>403 &mdash; Forbidden</h3>
<p><strong>Cause:</strong> Your user role doesn\'t have permission to access this page.</p>
<p><strong>Fix:</strong> Check your role in Profile. Contact your admin if you believe you should have access.</p>

<h3>500 &mdash; Server Error</h3>
<p><strong>Cause:</strong> An unexpected error on the server. This is automatically logged to Bug Reports.</p>
<p><strong>Fix:</strong> Check Bug Reports for the specific error. Common causes:</p>
<ul>
<li>Database connection lost &mdash; verify MySQL/MariaDB is running</li>
<li>Disk full &mdash; check server disk space</li>
<li>Permission issue &mdash; check file permissions on <code>storage/</code> and <code>bootstrap/cache/</code></li>
</ul>

<h3>Emails Not Sending</h3>
<p><strong>Cause:</strong> SMTP misconfiguration or provider blocking.</p>
<p><strong>Fix:</strong></p>
<ul>
<li>Verify SMTP settings in Settings &gt; Email</li>
<li>Click "Send Test Email" to check the connection</li>
<li>If using Gmail, ensure "App Passwords" is set up (regular passwords don\'t work with 2FA)</li>
<li>Check that port 587 (TLS) or 465 (SSL) is not blocked by your server\'s firewall</li>
</ul>

<h3>Leads Not Being Distributed</h3>
<p><strong>Cause:</strong> Distribution not configured or no eligible agents.</p>
<p><strong>Fix:</strong></p>
<ul>
<li>Check Settings &gt; ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Lead Routing' : 'Distribution') . ' &mdash; ensure a method is selected</li>
<li>Verify there are active agents with the right roles</li>
<li>For Hybrid mode, ensure the scheduled task <code>leads:assign-unclaimed</code> is running</li>
</ul>

<h3>AI Features Not Working</h3>
<p><strong>Cause:</strong> AI not configured, disabled, or API key issue.</p>
<p><strong>Fix:</strong></p>
<ul>
<li>Go to Settings &gt; AI and verify the provider and API key</li>
<li>Click "Test Connection" &mdash; it should return a success message</li>
<li>Check that AI is toggled ON</li>
<li>For Ollama, verify the Ollama server is running and accessible at the configured URL</li>
</ul>

<h3>CSV Import Failing</h3>
<p><strong>Cause:</strong> File format issues.</p>
<p><strong>Fix:</strong></p>
<ul>
<li>Ensure the file is UTF-8 encoded (not UTF-16 or Windows-1252)</li>
<li>Use comma delimiters (not semicolons or tabs)</li>
<li>First row must be column headers</li>
<li>Check file size against PHP\'s <code>upload_max_filesize</code> limit</li>
</ul>

<h3>Slow Performance</h3>
<p><strong>Fix:</strong></p>
<ul>
<li>Check <strong>Settings &gt; System</strong> for database connection health</li>
<li>Ensure PHP OPcache is enabled</li>
<li>Review active plugins &mdash; disable any unnecessary ones</li>
<li>Check server resources (CPU, RAM, disk I/O)</li>
<li>For large databases (10,000+ leads), ensure database indexes are intact</li>
</ul>

<h3>System Health Check</h3>
<p>Go to the <strong>System Health</strong> section on the main <strong>Settings</strong> page to see:</p>
<ul>
<li>PHP version and required extensions</li>
<li>Database connection status</li>
<li>Storage directory permissions</li>
<li>Scheduled task status</li>
<li>Active plugin count and health</li>
<li>API request logs</li>
</ul>'];
