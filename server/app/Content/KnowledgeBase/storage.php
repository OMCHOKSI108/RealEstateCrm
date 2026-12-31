<?php

return ['slug' => 'storage', 'title' => __('File Storage Configuration'), 'summary' => __('Configure local or S3-compatible cloud storage for files and photos.'), 'tags' => ['storage', 'S3', 'cloud', 'files', 'uploads', 'DigitalOcean', 'MinIO'], 'body' => '<h3>Storage Drivers</h3>
<p>Configure file storage in <strong>Settings &gt; Storage</strong>. RRRGroupCRM supports two storage drivers:</p>

<h4>Local Storage (Default)</h4>
<p>Files are stored on the server filesystem in the <code>storage/app/public</code> directory. This is the simplest option and requires no additional configuration.</p>
<ul>
<li>No external service needed</li>
<li>Limited by server disk space</li>
<li>Files are served directly by your web server</li>
</ul>

<h4>Amazon S3 / S3-Compatible</h4>
<p>Store files in the cloud for scalability, redundancy, and CDN capabilities. Compatible with:</p>
<ul>
<li><strong>Amazon S3</strong> &mdash; AWS\'s object storage</li>
<li><strong>DigitalOcean Spaces</strong> &mdash; S3-compatible cloud storage</li>
<li><strong>MinIO</strong> &mdash; Self-hosted S3-compatible storage</li>
<li><strong>Wasabi</strong> &mdash; Hot cloud storage</li>
<li><strong>Backblaze B2</strong> &mdash; S3-compatible mode</li>
</ul>

<h3>S3 Configuration</h3>
<table>
<thead><tr><th>Field</th><th>Description</th><th>Example</th></tr></thead>
<tbody>
<tr><td>Access Key ID</td><td>Your S3 access key</td><td><code>AKIAIOSFODNN7EXAMPLE</code></td></tr>
<tr><td>Secret Access Key</td><td>Your S3 secret (encrypted before storage)</td><td><code>wJalrXUtnFEMI/K7MDENG/...</code></td></tr>
<tr><td>Region</td><td>S3 region</td><td><code>us-east-1</code>, <code>eu-west-1</code></td></tr>
<tr><td>Bucket Name</td><td>The S3 bucket to use</td><td><code>my-crm-files</code></td></tr>
<tr><td>Endpoint URL</td><td>Custom endpoint (for non-AWS services)</td><td><code>https://nyc3.digitaloceanspaces.com</code></td></tr>
</tbody>
</table>

<div class="kb-callout">
<strong>Security:</strong> Your Secret Access Key is encrypted using Laravel\'s encryption before being stored in the database. It is never exposed in plain text.
</div>

<h3>After Switching</h3>
<p>When switching from Local to S3 (or vice versa), existing files remain in the original location. New uploads will use the new driver. To migrate existing files, you would need to manually copy them to the new storage location.</p>'];
