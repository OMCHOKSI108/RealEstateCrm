<?php

return ['slug' => 'api-setup', 'title' => __('API & Webhooks'), 'summary' => __('Set up your API key, web forms, and webhook event notifications.'), 'tags' => ['API', 'webhooks', 'Zapier', 'integration', 'forms', 'REST'], 'body' => '<h3>API Key</h3>
<p>Generate your API key in <strong>Settings &gt; API</strong>:</p>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Click <strong>Generate API Key</strong></div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Copy and securely store the key &mdash; it\'s shown only once</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Use the <strong>Enable/Disable</strong> toggle to control API access</div></div>

<h3>REST API Endpoints</h3>
<p>With an active API key, you can push leads via HTTP POST. The full API reference is available at <strong>API Docs</strong> in the sidebar, including:</p>
<ul>
<li>Lead creation and retrieval</li>
<li>Lead status updates</li>
<li>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client creation' : 'Buyer creation') . '</li>
<li>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Transaction stage updates' : 'Deal stage updates') . '</li>
<li>Activity logging</li>
<li>OpenAPI/Swagger spec download</li>
</ul>
<p>All API requests require the header: <code>X-API-Key: your-api-key</code></p>

<h3>Web Forms</h3>
<p>Once your API is enabled, you get an embeddable <strong>web form</strong>:</p>
<ul>
<li><strong>Direct Link</strong> &mdash; Share the URL for ' . (\App\Services\BusinessModeService::isRealEstate() ? 'prospects to fill out directly' : 'sellers to fill out directly') . '</li>
<li><strong>Embed Code</strong> &mdash; Copy the iframe HTML to embed on your website</li>
<li>Submissions automatically create leads with the configured lead source</li>
</ul>

<h3>Webhooks</h3>
<p>Configure webhook endpoints in <strong>Settings &gt; Webhooks</strong> to receive real-time HTTP POST notifications:</p>
<table>
<thead><tr><th>Event</th><th>Fires When</th></tr></thead>
<tbody>
<tr><td>lead.created</td><td>A new lead is added</td></tr>
<tr><td>lead.updated</td><td>Lead details are modified</td></tr>
<tr><td>lead.status_changed</td><td>Lead status changes</td></tr>
<tr><td>deal.stage_changed</td><td>Deal moves to a new pipeline stage</td></tr>
<tr><td>activity.logged</td><td>An activity is recorded</td></tr>
<tr><td>buyer.notified</td><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'A client is notified about a listing' : 'A buyer is notified about a deal') . '</td></tr>
<tr><td>sequence.step_executed</td><td>A sequence step is processed</td></tr>
</tbody>
</table>
<p>Webhooks support <strong>HMAC signing</strong> for payload verification. Each webhook can be individually enabled/disabled.</p>

<h3>Integration with Zapier</h3>
<p>Use the REST API with Zapier\'s Webhooks integration to connect RRRGroupCRM with 5,000+ apps. Common integrations:</p>
<ul>
<li>New lead from Facebook Lead Ads &rarr; Create lead in RRRGroupCRM</li>
<li>New lead from Google Forms &rarr; Create lead in RRRGroupCRM</li>
<li>Lead status changes in RRRGroupCRM &rarr; Send Slack notification</li>
</ul>'];
