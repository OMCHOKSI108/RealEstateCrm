<?php

return ['slug' => 'scheduled-tasks', 'title' => __('Scheduled Tasks & Cron Jobs'), 'summary' => __('Set up the server cron job and understand what runs automatically.'), 'tags' => ['cron', 'schedule', 'automation', 'server', 'artisan'], 'body' => '<h3>Setting Up the Cron Job</h3>
<p>RRRGroupCRM requires a single cron entry on your server to run all scheduled tasks. Add this to your server\'s crontab:</p>
<pre style="background: rgba(98,105,118,.08); padding: 0.75rem; border-radius: 4px; font-size: 0.85rem;"><code>* * * * * cd /path/to/rrrgroupcrm && php artisan schedule:run >> /dev/null 2>&1</code></pre>
<p>Replace <code>/path/to/rrrgroupcrm</code> with the actual path to your installation.</p>

<h3>Scheduled Commands</h3>
<table>
<thead><tr><th>Command</th><th>Frequency</th><th>Description</th></tr></thead>
<tbody>
<tr><td><code>sequences:process</code></td><td>Daily</td><td>Processes drip sequence steps for all enrolled leads</td></tr>
<tr><td><code>deals:check-due-diligence</code></td><td>Daily</td><td>Sends alerts for ' . (\App\Services\BusinessModeService::isRealEstate() ? 'transactions approaching their deadline' : 'deals approaching their due diligence deadline') . '</td></tr>
<tr><td><code>leads:assign-unclaimed</code></td><td>Every minute</td><td>Auto-assigns unclaimed leads in Hybrid distribution mode</td></tr>
<tr><td><code>backup:clean</code></td><td>Daily at 1 AM</td><td>Removes old backup files to prevent disk space issues</td></tr>
</tbody>
</table>

<h3>Verifying the Cron Job</h3>
<p>To check if your cron is running properly:</p>
<ul>
<li>Check <strong>Settings &gt; System</strong> for scheduled task status</li>
<li>Look for recent sequence processing in the audit log</li>
<li>Verify leads are being auto-assigned (if using Hybrid distribution)</li>
</ul>

<div class="kb-callout-warning kb-callout">
<strong>Important:</strong> Without the cron job, drip sequences won\'t process, ' . (\App\Services\BusinessModeService::isRealEstate() ? 'transaction deadline alerts won\'t fire' : 'due diligence alerts won\'t fire') . ', and hybrid lead distribution won\'t auto-assign. This is the single most important server configuration step.
</div>'];
