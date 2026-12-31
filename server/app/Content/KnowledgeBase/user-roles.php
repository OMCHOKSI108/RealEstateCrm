<?php

return ['slug' => 'user-roles', 'title' => __('User Roles & Permissions'), 'summary' => __('Understand what each role can access and how to assign them.'), 'tags' => [\App\Support\Constants::ENUM_ROLES, 'permissions', 'team', 'access control'], 'body' => '<h3>Overview</h3>
<p>RRRGroupCRM uses a role-based access control system with <strong>' . (\App\Services\BusinessModeService::isRealEstate() ? '4' : '5') . ' system roles</strong> and support for <strong>custom roles</strong>. Each role determines which sections of the CRM a user can see and interact with. Roles are assigned when inviting a user and can be changed by an admin at any time.</p>

<h3>Role Reference</h3>
' . (\App\Services\BusinessModeService::isRealEstate() ? '<table>
<thead><tr><th>Role</th><th>Description</th><th>Access Level</th></tr></thead>
<tbody>
<tr><td><strong>Admin</strong></td><td>Full system administrator</td><td>Everything &mdash; leads, transactions, clients, reports, settings, plugins, team management, impersonation, system health, audit log, bug reports</td></tr>
<tr><td><strong>Agent</strong></td><td>General-purpose agent</td><td>Leads, properties, calendar, tasks, activities, transactions, clients.</td></tr>
<tr><td><strong>Listing Agent</strong></td><td>Focuses on seller-side transactions and listings</td><td>Leads, properties, listings, calendar, tasks, activities. Manages seller relationships and property marketing.</td></tr>
<tr><td><strong>Buyers Agent</strong></td><td>Focuses on buyer-side transactions</td><td>Clients, transactions, showings, calendar, tasks. Helps clients find and purchase properties.</td></tr>
</tbody>
</table>' : '<table>
<thead><tr><th>Role</th><th>Description</th><th>Access Level</th></tr></thead>
<tbody>
<tr><td><strong>Admin</strong></td><td>Full system administrator</td><td>Everything &mdash; leads, deals, buyers, reports, settings, plugins, team management, impersonation, system health, audit log, bug reports</td></tr>
<tr><td><strong>Agent</strong></td><td>General-purpose agent</td><td>Leads, properties, calendar, tasks, activities. Similar to Acquisition Agent.</td></tr>
<tr><td><strong>Acquisition Agent</strong></td><td>Focuses on finding and qualifying leads</td><td>Leads, properties, calendar, tasks, activities. Cannot access buyers, pipeline, or settings.</td></tr>
<tr><td><strong>Disposition Agent</strong></td><td>Focuses on closing deals and managing buyers</td><td>Pipeline/deals, buyers, calendar, tasks. Cannot directly manage leads.</td></tr>
<tr><td><strong>Field Scout</strong></td><td>Drives for dollars and submits properties</td><td>Dashboard and property submissions only. Cannot access leads, deals, buyers, or settings.</td></tr>
</tbody>
</table>') . '

<h3>What Each Role Can Access</h3>
<h4>Admin</h4>
<ul>
<li>All features available in the CRM</li>
<li>Team management: invite/deactivate users, reset 2FA, impersonate users</li>
<li>System configuration: all settings tabs, plugins, API, storage, backups, GDPR</li>
<li>Reports, audit log, bug reports, API documentation</li>
<li>Can create other admin users</li>
</ul>

' . (\App\Services\BusinessModeService::isRealEstate() ? '<h4>Listing Agent / Agent</h4>
<ul>
<li>Lead management: create, view, edit, update status, log activities</li>
<li>Properties: view and manage property records and listings</li>
<li>Tasks and calendar</li>
<li>AI features on leads (if AI is enabled)</li>
<li>Kanban board for lead pipeline visualization</li>
<li>Bulk actions on leads (status change, assign, export)</li>
</ul>

<h4>Buyers Agent</h4>
<ul>
<li>Transaction pipeline: view and manage transactions, update stages</li>
<li>Client database: create, edit, import, export clients</li>
<li>Client matching and notification from transaction panels</li>
<li>Showings and calendar</li>
<li>Tasks and activities</li>
</ul>' : '<h4>Acquisition Agent / Agent</h4>
<ul>
<li>Lead management: create, view, edit, update status, log activities</li>
<li>Properties: view and manage property records</li>
<li>Tasks and calendar</li>
<li>AI features on leads (if AI is enabled)</li>
<li>Kanban board for lead pipeline visualization</li>
<li>Bulk actions on leads (status change, assign, export)</li>
</ul>

<h4>Disposition Agent</h4>
<ul>
<li>Deal pipeline: view and manage deals, update stages, upload documents</li>
<li>Buyer database: create, edit, import, export buyers</li>
<li>Buyer matching and notification from deal panels</li>
<li>Calendar and tasks</li>
<li>Cannot access the leads list directly</li>
</ul>

<h4>Field Scout</h4>
<ul>
<li>Dashboard with a simplified view</li>
<li>Property submission form (for driving-for-dollars discoveries)</li>
<li>View submitted properties</li>
<li>Cannot access leads, deals, buyers, reports, or settings</li>
</ul>') . '

<h3>Custom Roles &amp; Permissions</h3>
<p>Admins can create <strong>custom roles</strong> with fine-grained permissions at <strong>Settings &gt; Roles &amp; Permissions</strong>. The system includes 33 individual permissions across 9 groups:</p>
<ul>
<li><strong>Leads</strong> &mdash; view, create, edit, delete, import, export</li>
<li><strong>Properties</strong> &mdash; view, create, edit</li>
<li><strong>Deals</strong> &mdash; view, create, edit, manage documents</li>
<li><strong>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Clients' : 'Buyers') . '</strong> &mdash; view, create, edit, match</li>
<li><strong>Calendar, Reports, Sequences, Lists/Tags</strong> &mdash; view and manage</li>
<li><strong>Settings</strong> &mdash; manage settings, manage team, manage plugins</li>
</ul>
<p>System roles (Admin, Agent, etc.) cannot be deleted but their permissions can be customized. Custom roles are tenant-scoped and start with no permissions.</p>

<h3>Assigning Roles</h3>
<p>When inviting a new team member from <strong>Settings &gt; Team</strong>, select their role from the dropdown (includes both system roles and any custom roles you\'ve created). To change an existing user\'s role, admins can edit the user\'s profile. Role changes take effect immediately.</p>

<div class="kb-callout">
<strong>Tip:</strong> Use the principle of least privilege. Give each user only the access they need for their job function. Custom roles let you create exactly the right access level.
</div>'];
