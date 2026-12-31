<?php

return ['slug' => 'backups', 'title' => __('Database Backups'), 'summary' => __('Create, download, and manage database backups from the UI.'), 'tags' => ['backup', 'restore', 'database', 'safety', 'disaster recovery'], 'body' => '<h3>Overview</h3>
<p>Regular backups protect your data against accidental deletion, corruption, or server failures. Manage backups in <strong>Settings &gt; Backups</strong>.</p>

<h3>Creating a Backup</h3>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Go to <strong>Settings &gt; Backups</strong></div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Click <strong>Create Backup Now</strong></div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Wait for the process to complete (duration depends on database size)</div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">The new backup appears in the list with its filename, size, and creation date</div></div>

<h3>Managing Backups</h3>
<table>
<thead><tr><th>Action</th><th>Description</th></tr></thead>
<tbody>
<tr><td><strong>Download</strong></td><td>Download the backup file to your local computer for offsite storage</td></tr>
<tr><td><strong>Delete</strong></td><td>Remove a backup file from the server to free up disk space</td></tr>
</tbody>
</table>

<h3>Automatic Cleanup</h3>
<p>Old backups are automatically cleaned up daily at 1:00 AM via the <code>backup:clean</code> scheduled command. This prevents the backup directory from growing indefinitely.</p>

<h3>Best Practices</h3>
<ul>
<li><strong>Regular backups</strong> &mdash; Create backups before making major changes (bulk imports, plugin installations, updates)</li>
<li><strong>Offsite copies</strong> &mdash; Always download backups and store them somewhere other than the server (cloud storage, external drive, another server)</li>
<li><strong>Test restores</strong> &mdash; Periodically verify that your backups can be restored successfully</li>
<li><strong>Before updates</strong> &mdash; Always backup before updating RRRGroupCRM</li>
<li><strong>Before risky changes</strong> &mdash; Use a manual recovery snapshot in <strong>Settings &gt; System</strong> when you need a point-in-time restore package, not just a database backup</li>
</ul>

<div class="kb-callout-warning kb-callout">
<strong>Important:</strong> Backups include your database data only. Make sure to also backup your uploaded files (photos, documents) separately if using local storage.
</div>'];
