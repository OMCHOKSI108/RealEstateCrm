<?php

return ['slug' => 'lead-distribution', 'title' => __(\App\Services\BusinessModeService::isRealEstate() ? 'Lead Routing Methods' : 'Lead Distribution Methods'), 'summary' => __('Automatically assign new leads to your team using three strategies.'), 'tags' => ['distribution', 'routing', 'round robin', 'shark tank', \App\Support\Constants::ENUM_HYBRID, \App\Support\Constants::ENUM_ASSIGNMENT], 'body' => '<h3>Overview</h3>
<p>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Lead routing' : 'Lead distribution') . ' determines how new leads are assigned to your team. Configure it in <strong>Settings &gt; ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Lead Routing' : 'Distribution') . '</strong>.</p>

<h3>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Routing Methods' : 'Distribution Methods') . '</h3>

<h4>Round Robin</h4>
<p>Leads are automatically assigned to active agents in rotation, ensuring perfectly even distribution. The system tracks whose turn it is and cycles through all eligible agents.</p>
<ul>
<li>Fairest distribution method</li>
<li>No manual intervention required</li>
<li>Skips inactive/deactivated agents</li>
</ul>

<h4>Shark Tank</h4>
<p>New leads are broadcast to <strong>all agents</strong>. The first agent to click <strong>Claim</strong> on the lead wins it. Unclaimed leads stay in the pool for others to grab.</p>
<ul>
<li>Rewards fast-acting agents</li>
<li>Creates healthy competition</li>
<li>Agents see a "Claim" button on unclaimed leads</li>
</ul>

<h4>Hybrid (Recommended)</h4>
<p>Combines both approaches. New leads are broadcast (Shark Tank style). If no agent claims the lead within the <strong>claim window</strong> (configurable, default 3 minutes), the system auto-assigns it via Round Robin.</p>
<ul>
<li>Best of both worlds</li>
<li>Ensures no leads go unassigned</li>
<li>Configurable claim timeout</li>
</ul>

<h3>Timezone Routing</h3>
<p>When enabled, leads are routed to agents whose working timezone matches the lead\'s timezone (determined by the property zip code). This ensures ' . (\App\Services\BusinessModeService::isRealEstate() ? 'contacts are reached' : 'sellers are contacted') . ' during appropriate hours.</p>

<h3>Configuration Options</h3>
<table>
<thead><tr><th>Setting</th><th>Description</th></tr></thead>
<tbody>
<tr><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Routing Method' : 'Distribution Method') . '</td><td>Round Robin, Shark Tank, or Hybrid</td></tr>
<tr><td>Claim Window</td><td>Minutes before unclaimed leads get auto-assigned (Hybrid only)</td></tr>
<tr><td>Timezone Routing</td><td>Enable/disable timezone-based routing</td></tr>
<tr><td>Eligible Roles</td><td>Which roles receive lead assignments</td></tr>
</tbody>
</table>'];
