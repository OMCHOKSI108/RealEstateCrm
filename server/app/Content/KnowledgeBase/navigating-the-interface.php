<?php

return ['slug' => 'navigating-the-interface', 'title' => __('Navigating the Interface'), 'summary' => __('Learn the sidebar, search, notifications, and how pages are organized.'), 'tags' => ['navigation', 'sidebar', 'search', 'UI', 'dashboard'], 'body' => '<h3>Sidebar Navigation</h3>
<p>The left sidebar is your main navigation. It shows only the pages your role has access to. Common items include:</p>
<ul>
<li><strong>Dashboard</strong> &mdash; KPI cards, charts, recent activity, and quick actions</li>
<li><strong>Leads</strong> &mdash; Your lead database with list and Kanban views</li>
<li><strong>Properties</strong> &mdash; Property records linked to leads</li>
<li><strong>Calendar</strong> &mdash; Tasks and activities on a calendar view</li>
<li><strong>Pipeline</strong> &mdash; ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Transaction pipeline Kanban board' : 'Deal pipeline Kanban board') . '</li>
<li><strong>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Clients' : 'Buyers') . '</strong> &mdash; ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client database' : 'Cash buyer database') . '</li>
<li><strong>Reports</strong> &mdash; Analytics and performance dashboards</li>
<li><strong>Settings</strong> &mdash; All configuration (admin only)</li>
<li><strong>Help</strong> &mdash; This knowledge base</li>
</ul>

<h3>Global Search</h3>
<p>The search bar in the top-right corner searches across <strong>leads, ' . (\App\Services\BusinessModeService::isRealEstate() ? 'transactions, clients' : 'deals, buyers') . ', and properties</strong> simultaneously. Type at least 2 characters to see results. Click a result to jump directly to that record.</p>

<h3>Notifications</h3>
<p>The bell icon shows real-time notifications for:</p>
<ul>
<li>New leads assigned to you</li>
<li>Deal stage changes</li>
<li>Task reminders</li>
<li>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client match alerts' : 'Buyer match alerts') . '</li>
<li>Sequence step completions</li>
</ul>
<p>Click <strong>Mark all read</strong> to clear notifications, or click individual notifications to navigate to the relevant record.</p>

<h3>Dark Mode</h3>
<p>Click the <strong>sun/moon icon</strong> in the top-right corner to toggle between light and dark themes. Your preference is saved automatically and persists across sessions.</p>

<h3>Mobile Responsive</h3>
<p>RRRGroupCRM is fully responsive. On mobile devices, the sidebar collapses into a hamburger menu. All features work on phones and tablets, including the Kanban boards, forms, and data tables.</p>

<h3>Impersonation (Admin)</h3>
<p>Admins can impersonate any user to troubleshoot issues. Go to <strong>Settings &gt; Team</strong> and click the impersonate icon next to a user. A yellow banner appears at the top of the page while impersonating. Click <strong>Stop Impersonation</strong> to return to your admin account.</p>'];
