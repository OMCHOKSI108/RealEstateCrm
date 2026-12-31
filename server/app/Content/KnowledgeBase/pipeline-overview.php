<?php

return ['slug' => 'pipeline-overview', 'title' => __('Using the Deal Pipeline'), 'summary' => __('Manage deals from qualification through closing with the Kanban pipeline.'), 'tags' => ['pipeline', \App\Support\Constants::ENUM_DEALS, 'kanban', 'stages', \App\Support\Constants::ENUM_CLOSING], 'body' => '<h3>Overview</h3>
<p>The <strong>Pipeline</strong> is a Kanban board showing your active deals organized by stage. Each deal represents a transaction in progress.</p>

' . (\App\Services\BusinessModeService::isRealEstate() ? '<h3>Deal Stages</h3>
<table>
<thead><tr><th>Stage</th><th>Description</th></tr></thead>
<tbody>
<tr><td><strong>Lead</strong></td><td>New inquiry or prospect</td></tr>
<tr><td><strong>Listing Agreement</strong></td><td>Listing agreement signed with client</td></tr>
<tr><td><strong>Active Listing</strong></td><td>Property listed on MLS and marketed</td></tr>
<tr><td><strong>Showing</strong></td><td>Property being shown to prospective buyers</td></tr>
<tr><td><strong>Offer Received</strong></td><td>One or more offers received on the listing</td></tr>
<tr><td><strong>Under Contract</strong></td><td>Offer accepted, contract signed</td></tr>
<tr><td><strong>Inspection</strong></td><td>Inspection period and contingencies</td></tr>
<tr><td><strong>Appraisal</strong></td><td>Lender appraisal in progress</td></tr>
<tr><td><strong>Closing</strong></td><td>Preparing for and executing the closing</td></tr>
<tr><td><strong>Closed Won</strong></td><td>Transaction completed successfully</td></tr>
<tr><td><strong>Closed Lost</strong></td><td>Deal fell through</td></tr>
</tbody>
</table>' : '<h3>Deal Stages</h3>
<table>
<thead><tr><th>Stage</th><th>Description</th></tr></thead>
<tbody>
<tr><td><strong>Lead Qualified</strong></td><td>Lead has been vetted and is a potential deal</td></tr>
<tr><td><strong>Initial Offer</strong></td><td>Preparing or presenting the first offer</td></tr>
<tr><td><strong>Negotiation</strong></td><td>Back-and-forth on terms and price</td></tr>
<tr><td><strong>Under Contract</strong></td><td>Offer accepted, contract signed</td></tr>
<tr><td><strong>Due Diligence</strong></td><td>Title search, inspections, verifications</td></tr>
<tr><td><strong>Closing</strong></td><td>Preparing for and executing the closing</td></tr>
<tr><td><strong>Closed Won</strong></td><td>Transaction completed successfully</td></tr>
<tr><td><strong>Closed Lost</strong></td><td>Deal fell through</td></tr>
</tbody>
</table>') . '

<h3>The Deal Card</h3>
<p>Each deal card on the pipeline shows:</p>
<ul>
<li>Property address</li>
<li>Deal value (contract amount)</li>
<li>Assigned agent</li>
' . (\App\Services\BusinessModeService::isRealEstate() ? '<li>Transaction deadline countdown (if set)</li>
<li>Number of matched clients</li>' : '<li>Due diligence deadline countdown (if set)</li>
<li>Number of matched buyers</li>') . '
</ul>

<h3>Moving Deals</h3>
<p><strong>Drag and drop</strong> deal cards between columns to change their stage. You can also click a card to open the detail panel and change the stage from there.</p>

<h3>Deal Detail Panel</h3>
<p>Click any deal card to open a comprehensive detail panel showing:</p>
<ul>
' . (\App\Services\BusinessModeService::isRealEstate() ? '<li><strong>Financial Summary</strong> &mdash; Contract price, commission breakdown, listing details</li>' : '<li><strong>Financial Summary</strong> &mdash; Contract price, ARV, repair estimates, expected profit</li>') . '
<li><strong>Property Details</strong> &mdash; Full property record with photos</li>
<li><strong>Documents</strong> &mdash; Upload and manage contracts, title reports, inspection reports, etc.</li>
' . (\App\Services\BusinessModeService::isRealEstate() ? '<li><strong>Client Matches</strong> &mdash; Auto-matched clients with notify buttons</li>' : '<li><strong>Buyer Matches</strong> &mdash; Auto-matched buyers with notify buttons</li>') . '
<li><strong>Activity Log</strong> &mdash; Timeline of all deal-related activities</li>
<li><strong>AI Analysis</strong> &mdash; Risk assessment, opportunity scoring, and recommendations (if AI enabled)</li>
</ul>

' . (\App\Services\BusinessModeService::isRealEstate() ? '<h3>Transaction Deadline Tracking</h3>
<p>Set transaction deadlines on any deal. The system:</p>' : '<h3>Due Diligence Tracking</h3>
<p>Set a due diligence deadline on any deal. The system:</p>') . '
<ul>
<li>Shows a countdown timer on the deal card</li>
<li>Sends alerts when the deadline is approaching (within 3 days)</li>
<li>Marks deals as <strong>urgent</strong> when the deadline is within 2 days</li>
<li>Runs daily checks via the <code>deals:check-due-diligence</code> scheduled command</li>
</ul>

<h3>Documents</h3>
<p>Upload documents from the deal detail panel. Common document types:</p>
<ul>
<li>Purchase agreements / contracts</li>
<li>Title reports and title insurance</li>
<li>Inspection reports</li>
<li>Closing statements (HUD-1)</li>
' . (\App\Services\BusinessModeService::isRealEstate() ? '<li>Listing agreements</li>' : '<li>Assignment agreements</li>') . '
</ul>
<p>Documents are stored using your configured storage driver and can be downloaded at any time.</p>

<h3>Export</h3>
<p>Export your pipeline data as CSV using the <strong>Export</strong> button at the top of the pipeline page.</p>'];
