<?php

return ['slug' => 'plugin-system', 'title' => __('Plugin System Overview'), 'summary' => __('Extend RRRGroupCRM with plugins for SMS, integrations, and custom features.'), 'tags' => ['plugins', 'extensions', 'hooks', 'customization'], 'body' => '<h3>Overview</h3>
<p>RRRGroupCRM has a powerful plugin system that lets you extend functionality without modifying core code. Plugins can add new pages, sidebar menu items, dashboard widgets, settings tabs, and hook into CRM events.</p>

<h3>Managing Plugins</h3>
<p>Go to <strong>Plugins</strong> in the sidebar (admin only) to see all installed plugins. Each plugin shows:</p>
<ul>
<li>Name, version, and author</li>
<li>Description of what it does</li>
<li>Active/inactive status toggle</li>
</ul>

<h3>Installing a Plugin</h3>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Obtain the plugin as a <code>.zip</code> file</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Go to <strong>Plugins</strong> and click <strong>Upload Plugin</strong></div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Select the .zip file and upload</div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">The plugin is installed but <strong>inactive</strong> by default &mdash; toggle it on when ready</div></div>

<h3>Plugin Capabilities</h3>
<p>Plugins can:</p>
<ul>
<li><strong>Add sidebar menu items</strong> &mdash; Custom pages accessible from the navigation</li>
<li><strong>Add dashboard widgets</strong> &mdash; Extra widgets on the main dashboard</li>
<li><strong>Add settings tabs</strong> &mdash; Configuration pages in the settings area</li>
<li><strong>Register routes</strong> &mdash; Custom URL endpoints under <code>/plugin/{slug}/</code></li>
<li><strong>Hook into events</strong> &mdash; React to lead creation, deal stage changes, etc.</li>
<li><strong>Filter data</strong> &mdash; Modify data before it\'s saved or displayed</li>
</ul>

<h3>Available Hooks</h3>
<table>
<thead><tr><th>Hook</th><th>Fires When</th></tr></thead>
<tbody>
<tr><td><code>lead.created</code></td><td>A new lead is created</td></tr>
<tr><td><code>lead.updated</code></td><td>Lead details are modified</td></tr>
<tr><td><code>lead.status_changed</code></td><td>Lead status changes</td></tr>
<tr><td><code>deal.stage_changed</code></td><td>Deal moves to a new stage</td></tr>
<tr><td><code>activity.logged</code></td><td>An activity is recorded</td></tr>
<tr><td><code>buyer.notified</code></td><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'A client receives a listing notification' : 'A buyer receives a deal notification') . '</td></tr>
<tr><td><code>sequence.step_executed</code></td><td>A drip sequence step runs</td></tr>
</tbody>
</table>

<h3>Uninstalling Plugins</h3>
<p>To remove a plugin, first deactivate it, then click <strong>Uninstall</strong>. This deletes the plugin files from the server. Any data created by the plugin may remain in the database.</p>

<div class="kb-callout-warning kb-callout">
<strong>Caution:</strong> Only install plugins from trusted sources. Plugins have full access to your CRM data and server resources.
</div>'];
