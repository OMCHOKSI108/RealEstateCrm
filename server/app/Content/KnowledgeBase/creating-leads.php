<?php

return ['slug' => 'creating-leads', 'title' => __('Creating & Managing Leads'), 'summary' => __('Add leads manually, view details, update statuses, and manage photos.'), 'tags' => [\App\Support\Constants::ENUM_LEADS, 'contacts', 'create', 'edit', 'photos'], 'body' => '<h3>Creating a New Lead</h3>
<p>Navigate to <strong>Leads</strong> in the sidebar and click the <strong>Add Lead</strong> button. Fill in the following information:</p>

<h4>Required Fields</h4>
<ul>
<li><strong>First Name</strong> and <strong>Last Name</strong> &mdash; The ' . (\App\Services\BusinessModeService::isRealEstate() ? 'contact\'s' : 'seller\'s') . ' name</li>
<li><strong>Status</strong> &mdash; Starting status (defaults to "New")</li>
</ul>

<h4>Contact Information</h4>
<ul>
<li><strong>Phone</strong> &mdash; Primary phone number. The system checks this against the DNC (Do Not Contact) list automatically.</li>
<li><strong>Email</strong> &mdash; Email address for correspondence and sequences</li>
<li><strong>Mailing Address</strong> &mdash; Separate from the property address</li>
</ul>

<h4>Property Details</h4>
<ul>
<li><strong>Property Address</strong> &mdash; Street, city, state, zip code</li>
<li><strong>Property Type</strong> &mdash; Single Family, Multi-Family, Land, Commercial, etc.</li>
<li><strong>Bedrooms / Bathrooms / Square Footage</strong> &mdash; Property specs</li>
<li><strong>' . (\App\Services\BusinessModeService::isRealEstate() ? 'List Price</strong> and <strong>Estimated Value' : 'Estimated Value</strong> and <strong>Asking Price') . '</strong></li>
</ul>

<h4>Additional Fields</h4>
<ul>
<li><strong>Lead Source</strong> &mdash; Where the lead came from (' . (\App\Services\BusinessModeService::isRealEstate() ? 'Open House, Referral, Zillow, etc.' : 'Direct Mail, PPC, etc.') . ')</li>
<li><strong>Assigned To</strong> &mdash; Which agent handles this lead (auto-assigned if distribution is enabled)</li>
<li><strong>Notes</strong> &mdash; Free-text notes about the ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client\'s situation' : 'seller\'s situation') . '</li>
<li><strong>Tags</strong> &mdash; Categorize leads with custom tags</li>
</ul>

<h3>The Lead Detail Page</h3>
<p>Click any lead to open its detail page. This is your command center for that lead:</p>
<ul>
<li><strong>Contact Info</strong> &mdash; All ' . (\App\Services\BusinessModeService::isRealEstate() ? 'contact' : 'seller') . ' details with click-to-call and click-to-email</li>
<li><strong>Property Details</strong> &mdash; Full property record with photos</li>
<li><strong>Activity Timeline</strong> &mdash; Chronological log of all calls, emails, notes, meetings, and site visits</li>
<li><strong>Tasks</strong> &mdash; To-do items linked to this lead</li>
<li><strong>Motivation Score</strong> &mdash; Visual gauge showing ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client readiness' : 'seller motivation') . ' (0-100)</li>
<li><strong>AI Actions</strong> &mdash; Draft follow-up, summarize notes, score lead (if AI enabled)</li>
</ul>

<h3>Lead Photos</h3>
<p>Upload property photos directly from the lead detail page. Click the <strong>Upload Photos</strong> button in the property section. Supported formats: JPG, PNG, WEBP. Photos are stored using your configured storage driver (local or S3).</p>

<h3>Editing & Deleting Leads</h3>
<p>Click <strong>Edit</strong> on the lead detail page to update any field. To delete a lead, click the <strong>Delete</strong> button and confirm. Deletion is permanent and also removes associated activities, tasks, and photos.</p>

<div class="kb-callout-warning kb-callout">
<strong>DNC Check:</strong> When adding or editing a lead\'s phone number, the system automatically checks it against the DNC list. You\'ll see a warning if the number is flagged.
</div>'];
