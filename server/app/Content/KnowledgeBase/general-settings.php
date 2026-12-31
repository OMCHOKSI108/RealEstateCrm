<?php

return ['slug' => 'general-settings', 'title' => __('General Settings'), 'summary' => __('Configure company name, timezone, currency, date format, and branding.'), 'tags' => ['settings', 'company', 'timezone', 'currency', 'logo', 'branding'], 'body' => '<h3>Accessing Settings</h3>
<p>Navigate to <strong>Settings</strong> in the sidebar (admin only). Settings are organized into tabs across the top of the page.</p>

<h3>General Tab</h3>
<table>
<thead><tr><th>Setting</th><th>Description</th></tr></thead>
<tbody>
<tr><td>Company Name</td><td>Displayed in the sidebar, emails, and exported documents</td></tr>
<tr><td>Timezone</td><td>Used for date display, scheduling, and timezone routing</td></tr>
<tr><td>Currency</td><td>Display currency for monetary values (USD, EUR, GBP, etc.)</td></tr>
<tr><td>Date Format</td><td>How dates are displayed throughout the CRM</td></tr>
<tr><td>Company Logo</td><td>Upload a logo to replace the default RRRGroupCRM logo in the sidebar</td></tr>
<tr><td>Default Lead Status</td><td>Status assigned to new leads (default: "New")</td></tr>
</tbody>
</table>

<h3>Custom Fields</h3>
<p>Manage dropdown options used throughout the CRM in <strong>Settings &gt; Custom Fields</strong>:</p>
<ul>
<li><strong>Lead Sources</strong> &mdash; Add/remove marketing channels (' . (\App\Services\BusinessModeService::isRealEstate() ? 'Open House, Zillow, MLS, Referral, etc.' : 'Direct Mail, PPC, Cold Call, Driving for Dollars, etc.') . ')</li>
<li><strong>Lead Statuses</strong> &mdash; Default statuses are built-in but you can customize as needed</li>
<li><strong>Property Types</strong> &mdash; Add custom property type options</li>
</ul>

<h3>Branding</h3>
<p>Upload your company logo to customize the sidebar. The logo appears for all team members. Recommended size: 330px wide, transparent background PNG for best results with both light and dark themes.</p>'];
