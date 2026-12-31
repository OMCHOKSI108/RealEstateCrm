<?php

return ['slug' => 'first-steps', 'title' => __('First Steps After Installation'), 'summary' => __('Set up your CRM, configure your company, and invite your team.'), 'tags' => ['setup', 'onboarding', 'getting started', 'installation'], 'body' => '<h3>Welcome to RRRGroupCRM</h3>
<p>Congratulations on installing RRRGroupCRM! This guide will walk you through the essential first steps to get your ' . (\App\Services\BusinessModeService::isRealEstate() ? 'real estate brokerage' : 'real estate wholesaling business') . ' up and running.</p>

<h3>Step 1: Complete the Onboarding Wizard</h3>
<p>When you first log in as an administrator, you\'ll see the <strong>Onboarding Wizard</strong>. This guided setup helps you configure the essential settings:</p>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content"><strong>Company Profile</strong> &mdash; Set your company name, timezone, currency, and date format. These appear throughout the CRM and on exported documents.</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content"><strong>Invite Team Members</strong> &mdash; Add ' . (\App\Services\BusinessModeService::isRealEstate() ? 'listing agents and buyers agents' : 'acquisition agents, disposition agents, field scouts,') . ' or general agents to your account. Each will receive a login link via email.</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content"><strong>Create Your First Lead</strong> &mdash; Add your first ' . (\App\Services\BusinessModeService::isRealEstate() ? 'new lead or client inquiry' : 'motivated seller lead') . ' to get familiar with the lead management system.</div></div>
<p>You can skip the wizard and configure everything manually later in <strong>Settings</strong>.</p>

<h3>Step 2: Configure Your Settings</h3>
<p>Navigate to <strong>Settings</strong> in the sidebar to fine-tune your CRM:</p>
<table>
<thead><tr><th>Tab</th><th>What to Configure</th></tr></thead>
<tbody>
<tr><td>General</td><td>Company name, timezone, currency, date format, default lead status</td></tr>
<tr><td>Team</td><td>Invite users, assign roles, manage active/inactive members</td></tr>
<tr><td>Roles &amp; Permissions</td><td>Create custom roles, assign granular permissions via the permission matrix</td></tr>
<tr><td>Distribution</td><td>Choose how new leads are assigned (Round Robin, Shark Tank, or Hybrid)</td></tr>
<tr><td>Email</td><td>SMTP settings so the CRM can send emails on your behalf</td></tr>
<tr><td>Webhooks</td><td>Outbound HTTP callbacks on CRM events with HMAC signing</td></tr>
<tr><td>Languages</td><td>View, upload, and edit translation files for multi-language support</td></tr>
<tr><td>API</td><td>Generate an API key to receive leads from external sources</td></tr>
<tr><td>AI</td><td>Connect your AI provider (OpenAI, Claude, Gemini, Ollama) for smart features</td></tr>
<tr><td>System</td><td>Review health checks, current version, and latest release metadata from the website</td></tr>
</tbody>
</table>

<h3>Step 3: Set Up Your Lead Sources</h3>
<p>Before adding leads, configure your lead sources in <strong>Settings &gt; Custom Fields</strong>. Default sources include ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Website, Referral, Open House, Sign Call, PPC, SEO, Social Media, Zillow, Realtor.com, MLS, Sphere of Influence, and Past Client' : 'Cold Call, Direct Mail, Website, Referral, Driving for Dollars, PPC, SEO, Social Media, and List Import') . '. Add custom sources to match your marketing channels.</p>

<h3>Step 4: Enable Your API (Optional)</h3>
<p>If you receive leads from Zapier, landing pages, or ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client communication tools' : 'skip tracing tools') . ', go to <strong>Settings &gt; API</strong> and click <strong>Generate API Key</strong>. This gives you:</p>
<ul>
<li>A REST API endpoint for pushing leads programmatically</li>
<li>An embeddable web form URL you can share or embed on your website</li>
<li>Webhook support for real-time event notifications</li>
</ul>

<h3>Step 5: Invite Your Team</h3>
<p>Go to <strong>Settings &gt; Team</strong> to add team members. Choose the right role for each person (see the <a href="' . url('/help/user-roles') . '">User Roles</a> article for details), set an initial password, and save the user.</p>

<h3>Step 6: Check Your Version &amp; Update Status</h3>
<p>Open <strong>Settings &gt; System</strong> to review the current installed version and system health information.</p>

<div class="kb-callout-success kb-callout">
<strong>You\'re all set!</strong> Start adding leads, building your pipeline, and closing ' . (\App\Services\BusinessModeService::isRealEstate() ? 'transactions' : \App\Support\Constants::ENUM_DEALS) . '. Use the sidebar navigation to access all features.
</div>'];
