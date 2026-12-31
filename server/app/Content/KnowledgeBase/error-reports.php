<?php

return ['slug' => 'error-reports', 'title' => __('Viewing & Reporting Errors'), 'summary' => __('Access captured error logs, export bug reports, and send them to support.'), 'tags' => ['errors', 'bugs', 'troubleshooting', 'support', 'debug'], 'body' => '<h3>Automatic Error Capture</h3>
<p>RRRGroupCRM automatically captures all application errors and logs them to the <strong>Bug Reports</strong> page. When something goes wrong, the system records:</p>
<ul>
<li>Error message and exception type</li>
<li>File and line number where the error occurred</li>
<li>Full stack trace</li>
<li>URL that was being accessed</li>
<li>HTTP method (GET, POST, etc.)</li>
<li>User who triggered the error</li>
<li>IP address and user agent</li>
<li>Request context (form data, excluding passwords)</li>
</ul>

<h3>Viewing Errors</h3>
<p>Go to <strong>Bug Reports</strong> in the sidebar (admin only). The list shows all captured errors with:</p>
<ul>
<li><strong>Level</strong> &mdash; Error (orange), Warning (yellow), or Critical (red)</li>
<li><strong>Message</strong> &mdash; Short description of what went wrong</li>
<li><strong>File</strong> &mdash; Which file caused the error</li>
<li><strong>When</strong> &mdash; Relative timestamp</li>
<li><strong>Status</strong> &mdash; Open or Resolved</li>
</ul>

<h4>Filtering</h4>
<p>Use the filter bar to narrow down errors by:</p>
<ul>
<li>Level (Error, Warning, Critical)</li>
<li>Status (Unresolved, Resolved)</li>
<li>Search text (matches message, URL, and file name)</li>
</ul>

<h3>Exporting a Bug Report</h3>
<p>To report an issue to support:</p>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Click on an error to view its details</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Click <strong>Export Bug Report</strong></div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">A JSON file downloads containing the full error details, stack trace, and system information (PHP version, Laravel version, OS, database driver)</div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">Send this file to support for fast debugging</div></div>

<h3>Managing Errors</h3>
<ul>
<li><strong>Mark Resolved</strong> &mdash; Click to mark an error as fixed. It stays in the list for reference.</li>
<li><strong>Reopen</strong> &mdash; If the error recurs, mark it as open again.</li>
<li><strong>Clear Resolved</strong> &mdash; Permanently delete all resolved errors to clean up the list.</li>
</ul>'];
