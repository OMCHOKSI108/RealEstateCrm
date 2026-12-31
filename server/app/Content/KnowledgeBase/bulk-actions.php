<?php

return ['slug' => 'bulk-actions', 'title' => __('Bulk Actions & DNC Management'), 'summary' => __('Perform bulk operations on leads and manage Do Not Contact lists.'), 'tags' => ['bulk', 'DNC', 'mass update', 'export', 'tags'], 'body' => '<h3>Bulk Actions</h3>
<p>From the leads list, select multiple leads using the checkboxes, then use the <strong>Bulk Actions</strong> dropdown:</p>
<ul>
<li><strong>Change Status</strong> &mdash; Set all selected leads to a specific status</li>
<li><strong>Assign To</strong> &mdash; Reassign all selected leads to a different agent</li>
<li><strong>Add Tags</strong> &mdash; Apply one or more tags to all selected leads</li>
<li><strong>Export</strong> &mdash; Download selected leads as a CSV file</li>
<li><strong>Delete</strong> &mdash; Permanently delete selected leads (with confirmation)</li>
</ul>

<h3>Lead Export</h3>
<p>Click the <strong>Export</strong> button at the top of the leads list to download all leads (or filtered results) as a CSV file. The export includes all lead fields, property details, and the current status.</p>

<h3>Tags</h3>
<p>Tags help you categorize and segment leads. Create tags in <strong>Tags</strong> (sidebar), then apply them from the lead detail page or via bulk actions. Examples: ' . (\App\Services\BusinessModeService::isRealEstate() ? '"Hot List", "Open House Lead", "Past Client", "Relocation"' : '"Hot List", "Driving for Dollars", "Absentee Owner", "Probate"') . '.</p>

<h3>DNC (Do Not Contact) Management</h3>
<p>Manage your DNC list in <strong>Settings &gt; DNC</strong>:</p>
<ul>
<li><strong>Add Individual</strong> &mdash; Enter a phone number to add to the DNC list</li>
<li><strong>Bulk Import</strong> &mdash; Upload a CSV of phone numbers</li>
<li><strong>Automatic Checking</strong> &mdash; When creating or editing leads, phone numbers are checked against the DNC list automatically</li>
<li><strong>Remove</strong> &mdash; Delete entries from the DNC list</li>
</ul>

<div class="kb-callout-warning kb-callout">
<strong>Legal Compliance:</strong> Maintaining an accurate DNC list is a legal requirement. Always honor do-not-contact requests immediately.
</div>'];
