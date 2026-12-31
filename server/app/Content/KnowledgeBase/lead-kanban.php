<?php

return ['slug' => 'lead-kanban', 'title' => __('Lead Kanban Board'), 'summary' => __('Visualize your leads in a drag-and-drop Kanban board.'), 'tags' => ['kanban', 'board', 'drag and drop', 'visual'], 'body' => '<h3>Accessing the Kanban Board</h3>
<p>From the <strong>Leads</strong> page, click the <strong>Kanban</strong> button in the header to switch from list view to board view. You can switch back at any time.</p>

<h3>How It Works</h3>
<p>The Kanban board displays leads as cards organized into columns by status. Each column represents a lead status.</p>

<h4>Card Information</h4>
<p>Each card shows at a glance:</p>
<ul>
<li>Lead name and phone number</li>
<li>Property address (if available)</li>
<li>Assigned agent</li>
<li>Lead source badge</li>
<li>Motivation score indicator</li>
</ul>

<h3>Moving Leads</h3>
<p>To change a lead\'s status, simply <strong>drag the card</strong> from one column and <strong>drop it</strong> into another. The status updates instantly and triggers all associated events (webhooks, audit log, plugin hooks).</p>

<div class="kb-callout">
<strong>Tip:</strong> The Kanban board uses native HTML5 drag and drop &mdash; no plugins required. It works on both desktop and touch devices.
</div>

<h3>Column Counts</h3>
<p>Each column header shows the total number of leads in that status. This gives you an at-a-glance view of your pipeline health and helps identify bottlenecks (e.g., too many leads stuck in "' . (\App\Services\BusinessModeService::isRealEstate() ? 'Consultation' : 'Contacted') . '").</p>'];
