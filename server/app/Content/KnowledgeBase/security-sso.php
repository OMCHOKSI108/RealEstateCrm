<?php

return ['slug' => 'security-sso', 'title' => __('Security & Single Sign-On'), 'summary' => __('Configure 2FA enforcement, SSO providers, and related access controls.'), 'tags' => ['security', 'SSO', '2FA', 'Google login', 'password'], 'body' => '<h3>Two-Factor Authentication</h3>
<p>RRRGroupCRM supports TOTP-based two-factor authentication. Users can enable 2FA from their <strong>Profile</strong> page:</p>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Go to <strong>Profile &gt; Two-Factor Authentication</strong></div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Scan the QR code with your authenticator app (Google Authenticator, Authy, 1Password, etc.)</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Enter the 6-digit code to confirm and activate 2FA</div></div>

<h3>Security Settings</h3>
<p>Admins can configure authentication and integration security in <strong>Settings &gt; Integrations</strong>:</p>
<table>
<thead><tr><th>Setting</th><th>Description</th></tr></thead>
<tbody>
<tr><td>Require 2FA</td><td>Force all users to set up 2FA before accessing the CRM</td></tr>
<tr><td>SSO Providers</td><td>Configure plugin-based SSO providers that implement the CRM\'s SSO contracts</td></tr>
<tr><td>Plugin Providers</td><td>Add custom 2FA, SSO, or SMS providers through plugins and integrations</td></tr>
</tbody>
</table>

<h3>Single Sign-On (SSO)</h3>
<p>RRRGroupCRM includes an SSO framework, but SSO providers are added through plugins or custom integrations. That means there are no built-in Google, Microsoft, or Okta sign-in providers in the base package.</p>
<p>Once an SSO plugin is installed, users can sign in with the provider configured for your tenant. Typical examples include:</p>
<ul>
<li><strong>Google</strong> &mdash; Sign in with Google Workspace or personal Gmail</li>
<li><strong>Microsoft</strong> &mdash; Sign in with Microsoft 365 / Azure AD</li>
<li><strong>Okta</strong> or other identity providers &mdash; via plugin-based SSO connectors</li>
</ul>
<p>Configure SSO in <strong>Settings &gt; Integrations</strong> after installing the relevant provider plugin. You\'ll need the provider\'s client credentials and callback configuration required by that plugin.</p>

<h3>Security Headers</h3>
<p>RRRGroupCRM automatically sends security headers on every response:</p>
<ul>
<li><code>X-Content-Type-Options: nosniff</code></li>
<li><code>X-Frame-Options: SAMEORIGIN</code></li>
<li><code>X-XSS-Protection: 1; mode=block</code></li>
<li><code>Referrer-Policy: strict-origin-when-cross-origin</code></li>
</ul>'];
