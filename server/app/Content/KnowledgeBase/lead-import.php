<?php

return ['slug' => 'lead-import', 'title' => __('Importing Leads via CSV'), 'summary' => __('Bulk-import leads from spreadsheets with intelligent column mapping.'), 'tags' => ['import', 'CSV', 'bulk', 'spreadsheet', 'lists'], 'body' => '<h3>Overview</h3>
<p>Import thousands of leads at once from CSV files. This is ideal for ' . (\App\Services\BusinessModeService::isRealEstate() ? 'uploading IDX feeds, MLS exports, open house sign-in sheets, or migrating from another CRM' : 'uploading skip tracing results, purchased lead lists, or migrating from another CRM') . '.</p>

<h3>How to Import</h3>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Go to <strong>Lists</strong> in the sidebar and click <strong>Import</strong>.</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Upload your CSV file. The system reads the column headers from the first row.</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content"><strong>Map columns</strong> &mdash; Match your CSV columns to RRRGroupCRM fields (first name, last name, phone, email, address, etc.). If AI is enabled, click <strong>AI Suggest Mapping</strong> to auto-detect column mappings.</div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">Choose a <strong>list name</strong> to group the imported leads. Optionally set a default source and status.</div></div>
<div class="kb-step"><span class="kb-step-num">5</span><div class="kb-step-content">Click <strong>Import</strong>. The system processes the file, skips duplicates (based on phone or email), and checks against the DNC list.</div></div>

<h3>Import Results</h3>
<p>After import, you\'ll see a summary showing:</p>
<ul>
<li>Total rows processed</li>
<li>Leads imported successfully</li>
<li>Duplicates skipped</li>
<li>DNC matches flagged</li>
<li>Rows with errors</li>
</ul>

<h3>Managing Lists</h3>
<p>Imported leads are grouped into <strong>Lists</strong>. From the Lists page you can:</p>
<ul>
<li>View all leads in a specific list</li>
<li>See import history and stats</li>
<li>Delete a list (does not delete the leads themselves)</li>
</ul>

<div class="kb-callout">
<strong>CSV Format:</strong> The file must be UTF-8 encoded with comma separators. The first row must contain column headers. Maximum file size depends on your PHP configuration (typically 2-8 MB).
</div>'];
