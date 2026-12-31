<?php

return ['slug' => 'lead-statuses', 'title' => __('Lead Statuses & Workflow'), 'summary' => __('Understand how leads move through the sales pipeline stages.'), 'tags' => [\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_WORKFLOW, 'pipeline', 'stages'], 'body' => '<h3>Status Progression</h3>
<p>Every lead has a status that tracks where they are in your sales pipeline. Leads typically progress through these statuses:</p>

' . (\App\Services\BusinessModeService::isRealEstate() ? '<table>
<thead><tr><th>Status</th><th>Description</th><th>Typical Actions</th></tr></thead>
<tbody>
<tr><td><strong>New</strong></td><td>Just entered the system</td><td>Initial outreach, first contact</td></tr>
<tr><td><strong>Inquiry</strong></td><td>Prospect has reached out or been contacted</td><td>Respond to inquiry, qualify interest</td></tr>
<tr><td><strong>Consultation</strong></td><td>Meeting or call has occurred</td><td>Needs assessment, market presentation</td></tr>
<tr><td><strong>Active Client</strong></td><td>Signed engagement, actively working together</td><td>Property search, listing prep, showings</td></tr>
<tr><td><strong>Nurture</strong></td><td>Not ready now, stay in touch</td><td>Drip campaigns, periodic check-ins</td></tr>
<tr><td><strong>Closed Won</strong></td><td>Transaction completed successfully</td><td>Final documentation, referral request</td></tr>
<tr><td><strong>Closed Lost</strong></td><td>Lead did not convert</td><td>Log reason, potentially re-engage later</td></tr>
<tr><td><strong>Dead</strong></td><td>Permanently disqualified</td><td>No further action</td></tr>
</tbody>
</table>' : '<table>
<thead><tr><th>Status</th><th>Description</th><th>Typical Actions</th></tr></thead>
<tbody>
<tr><td><strong>New</strong></td><td>Just entered the system</td><td>Initial outreach, first call attempt</td></tr>
<tr><td><strong>Contacted</strong></td><td>You\'ve spoken with the seller</td><td>Qualifying questions, assess motivation</td></tr>
<tr><td><strong>Negotiating</strong></td><td>Active discussions on terms</td><td>Property evaluation, comparable analysis, offer prep</td></tr>
<tr><td><strong>Offer Made</strong></td><td>You\'ve submitted an offer</td><td>Waiting for response, follow-up, negotiation</td></tr>
<tr><td><strong>Under Contract</strong></td><td>Offer accepted, contract signed</td><td>Due diligence, title search, find buyers &mdash; a Deal is typically created at this stage</td></tr>
<tr><td><strong>Closed Won</strong></td><td>Deal completed successfully</td><td>Final documentation, payment</td></tr>
<tr><td><strong>Closed Lost</strong></td><td>Lead did not convert</td><td>Log reason, potentially re-engage later</td></tr>
<tr><td><strong>On Hold</strong></td><td>Temporarily paused</td><td>Seller not ready, follow up later</td></tr>
<tr><td><strong>DNC</strong></td><td>Do Not Contact</td><td>No further outreach allowed</td></tr>
</tbody>
</table>') . '

<h3>Changing Status</h3>
<p>There are several ways to update a lead\'s status:</p>
<ul>
<li><strong>Lead Detail Page</strong> &mdash; Click the status dropdown and select the new status</li>
<li><strong>Leads List</strong> &mdash; Use the quick-action dropdown on any row</li>
<li><strong>Kanban Board</strong> &mdash; Drag and drop cards between columns</li>
<li><strong>Bulk Actions</strong> &mdash; Select multiple leads and change their status at once</li>
</ul>

<h3>Automatic Status Triggers</h3>
<p>The system fires events on status changes that can trigger:</p>
<ul>
<li>Webhook notifications to external services</li>
<li>Plugin hooks for custom behavior</li>
<li>Audit log entries for compliance tracking</li>
<li>Sequence enrollment/unenrollment</li>
</ul>'];
