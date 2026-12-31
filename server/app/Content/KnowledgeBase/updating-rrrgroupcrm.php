<?php

return ['slug' => 'updating-rrrgroupcrm', 'title' => __('Updating RRRGroupCRM'), 'summary' => __('How normal upgrades work, what to preserve, and why a reinstall is not required.'), 'tags' => ['upgrade', \App\Support\Constants::ENUM_UPDATE, 'version', 'release', 'maintenance'], 'body' => '<h3>Normal Upgrades Do Not Require Reinstalling</h3>
<p>A standard RRRGroupCRM upgrade is a file-replacement and migration process, not a fresh installation.</p>

<h3>Before You Upgrade</h3>
<ul>
<li>If you have a staging environment, test the release there before touching production</li>
<li>Confirm your plugins, integrations, custom automations, and background jobs still behave as expected</li>
<li>Back up your database</li>
<li>Back up your <code>.env</code> file</li>
<li>Back up <code>storage/</code>, uploads, and any custom plugins</li>
</ul>

<h3>Upgrade Steps</h3>
<p>The preferred path is now the built-in updater in <strong>Settings &gt; System</strong>.</p>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Upload the official RRRGroupCRM release ZIP in the <strong>Safe Update Manager</strong>.</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Review the staged update warnings before applying it.</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Click <strong>Snapshot, Backup, and Apply Update</strong>. RRRGroupCRM will create a fresh database backup and a recovery snapshot automatically before patching the app.</div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">The updater preserves <code>.env</code>, <code>storage/</code>, <code>public/storage</code>, and <code>plugins/</code>, then runs migrations and a post-update health check.</div></div>
<div class="kb-step"><span class="kb-step-num">5</span><div class="kb-step-content">After the staging environment passes, apply the same release to production during a low-risk maintenance window.</div></div>
<div class="kb-step"><span class="kb-step-num">6</span><div class="kb-step-content">If you cannot use the in-app updater, fall back to the manual file-replacement process from the upgrade guide.</div></div>

<h3>Manual Upgrade &amp; OPcache</h3>
<p>If you upgrade by replacing files manually (rsync, scp, or unzipping a release), you must flush PHP OPcache after syncing the new files. Otherwise PHP may continue serving stale compiled bytecode from the previous version, which can cause 500 errors.</p>
<p>The easiest way is to run the included deployment helper:</p>
<pre><code>bash scripts/deploy.sh</code></pre>
<p>This runs migrations, clears Laravel caches, and reloads PHP-FPM to flush OPcache. If you prefer to do it manually, restart or reload your PHP-FPM service after syncing files:</p>
<pre><code>sudo systemctl reload php8.4-fpm</code></pre>
<p>The built-in Safe Update Manager handles OPcache flushing automatically.</p>

<h3>What Recovery Snapshots Are For</h3>
<p>Recovery snapshots are point-in-time restore points created immediately before the update starts. Use them to return the CRM to the last known-good state if an upgrade fails badly.</p>
<p>The best time to create a snapshot is right before applying the update. That keeps the amount of newer code and data you would lose during a restore as small as possible.</p>
<p>Administrators can also create manual recovery snapshots from <strong>Settings &gt; System</strong> before risky maintenance, custom development, or major configuration changes.</p>
<p>When you create, apply, or restore a snapshot or update from the UI, keep the page open until the action finishes. RRRGroupCRM now shows a waiting overlay and blocks duplicate submits so the same action is not triggered multiple times by accident.</p>
<p>Snapshot restores support both <code>.sql</code> and <code>.sql.gz</code> backups on Windows and Linux. Windows users do not need an external <code>gunzip</code> binary for restores triggered by the product.</p>

<h3>Version &amp; Update Visibility</h3>
<p>Open <strong>Settings &gt; System</strong> to compare your installed version against the latest release metadata published on the website. The version reported there comes from the root <code>VERSION</code> file packaged with the CRM.</p>

<h3>Installed Marker Recovery</h3>
<p>If <code>storage/installed.lock</code> is missing but the application still points to the correct production database and that database already contains the expected tenant and user records, RRRGroupCRM recreates the marker automatically instead of forcing the installer again.</p>

<div class="kb-callout-warning kb-callout">
<strong>Important:</strong> Do not rerun the installer for a normal upgrade. The Safe Update Manager reduces risk, but it does not replace testing production upgrades on staging first when staging is available. Restoring a recovery snapshot also replaces newer code and database changes created after the snapshot time.
</div>'];
