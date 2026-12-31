<?php

return ['slug' => 'gdpr', 'title' => __('GDPR Compliance Tools'), 'summary' => __('Export and anonymize user and contact data for privacy compliance.'), 'tags' => ['GDPR', 'privacy', 'data export', 'anonymize', 'compliance', 'right to erasure'], 'body' => '<h3>Overview</h3>
<p>RRRGroupCRM provides built-in tools to help you comply with GDPR and other data protection regulations. Access these in <strong>Settings &gt; GDPR</strong>.</p>

<h3>Available Tools</h3>

<h4>Export User Data (Article 15 &mdash; Right of Access)</h4>
<p>Generate a comprehensive JSON file containing all data for a team member:</p>
<ul>
<li>Profile information (name, email, role)</li>
<li>All leads they created or are assigned to</li>
<li>Activities they logged</li>
<li>Tasks they created</li>
<li>Audit log entries for their actions</li>
</ul>

<h4>Anonymize User (Article 17 &mdash; Right to Erasure)</h4>
<p>Replace a user\'s personal data with anonymous placeholders and deactivate their account. This:</p>
<ul>
<li>Replaces name with "Anonymized User"</li>
<li>Clears email, phone, and other PII</li>
<li>Deactivates the account</li>
<li>Preserves the record structure for analytics</li>
</ul>

<h4>Export Contact Data</h4>
<p>Generate a JSON export for a specific lead/contact, including their property details, activities, and all associated records.</p>

<h4>Anonymize Contact</h4>
<p>Remove all personally identifiable information from a lead record while keeping it for statistical and analytical purposes.</p>

<h3>Audit Trail</h3>
<p>All GDPR actions are automatically recorded in the <strong>Audit Log</strong>, creating a compliance trail showing what data was exported or anonymized, by whom, and when.</p>

<div class="kb-callout">
<strong>Legal Note:</strong> These tools assist with GDPR compliance but do not constitute legal advice. Consult with a data protection officer or legal professional to ensure your specific usage complies with applicable regulations.
</div>'];
