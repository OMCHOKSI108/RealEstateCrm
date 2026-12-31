<?php

return ['slug' => 'email-templates', 'title' => __('Email Templates'), 'summary' => __('Create reusable email templates for outreach and notifications.'), 'tags' => [\App\Support\Constants::ENUM_EMAIL, 'templates', 'outreach', 'SMTP'], 'body' => '<h3>Managing Templates</h3>
<p>Go to <strong>Settings &gt; Email &gt; Manage Email Templates</strong> to create and manage reusable email templates.</p>

<h3>Creating a Template</h3>
<p>Each template has:</p>
<ul>
<li><strong>Name</strong> &mdash; Internal identifier (e.g., "Initial Outreach", "Under Contract Notification")</li>
<li><strong>Subject Line</strong> &mdash; The email subject</li>
<li><strong>Body</strong> &mdash; HTML email content</li>
</ul>

<h3>Using Templates</h3>
<p>Templates can be used in:</p>
<ul>
<li>Sequence email steps</li>
<li>Manual outreach from lead detail pages</li>
<li>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client notification emails' : 'Buyer notification emails') . '</li>
</ul>

<h3>Preview</h3>
<p>Click <strong>Preview</strong> to see how the template will render before sending. This shows the formatted HTML as the recipient would see it.</p>

<h3>SMTP Configuration</h3>
<p>Before sending emails, configure your SMTP settings in <strong>Settings &gt; Email</strong>:</p>
<table>
<thead><tr><th>Field</th><th>Description</th></tr></thead>
<tbody>
<tr><td>SMTP Host</td><td>e.g., smtp.gmail.com, smtp.office365.com</td></tr>
<tr><td>SMTP Port</td><td>587 (TLS) or 465 (SSL)</td></tr>
<tr><td>Username</td><td>Your email address</td></tr>
<tr><td>Password</td><td>App password or SMTP password</td></tr>
<tr><td>Encryption</td><td>TLS (recommended) or SSL</td></tr>
<tr><td>From Address</td><td>The "from" email for outgoing messages</td></tr>
<tr><td>From Name</td><td>Display name for outgoing messages</td></tr>
</tbody>
</table>
<p>Click <strong>Send Test Email</strong> after configuring to verify your settings work.</p>'];
