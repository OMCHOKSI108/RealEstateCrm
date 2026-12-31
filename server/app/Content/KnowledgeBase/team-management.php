<?php

return ['slug' => 'team-management', 'title' => __('Team Management'), 'summary' => __('Invite agents, manage user accounts, reset 2FA, and impersonate users.'), 'tags' => ['team', 'invite', 'agents', 'users', '2FA', 'impersonate'], 'body' => '<h3>Inviting Team Members</h3>
<p>Go to <strong>Settings &gt; Team</strong> and use the team form at the top of the page:</p>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Enter the person\'s <strong>name</strong> and <strong>email address</strong></div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Select their <strong>role</strong> (' . (\App\Services\BusinessModeService::isRealEstate() ? 'Admin, Agent, Listing Agent, or Buyers Agent' : 'Admin, Agent, Acquisition Agent, Disposition Agent, or Field Scout') . ')</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Set an <strong>initial password</strong> for the new user</div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">Click <strong>Add</strong> to create the account</div></div>

<h3>Managing Existing Users</h3>
<p>The Team tab shows all users with their:</p>
<ul>
<li>Name and email</li>
<li>Role</li>
<li>Active/inactive status</li>
<li>2FA status</li>
<li>Last login date</li>
</ul>

<h3>Available Actions</h3>
<table>
<thead><tr><th>Action</th><th>Description</th></tr></thead>
<tbody>
<tr><td><strong>Toggle Active</strong></td><td>Activate/deactivate a user. Inactive users cannot log in.</td></tr>
<tr><td><strong>Reset 2FA</strong></td><td>Clear a user\'s two-factor authentication if they lost their authenticator device.</td></tr>
<tr><td><strong>Impersonate</strong></td><td>Log in as this user to see the CRM from their perspective. Useful for troubleshooting.</td></tr>
</tbody>
</table>

<h3>Two-Factor Authentication (2FA)</h3>
<p>Users can enable 2FA from their <strong>Profile</strong> page using any TOTP authenticator app (Google Authenticator, Authy, etc.). Admins can optionally require 2FA for all users. If a user loses their device, an admin can reset their 2FA from the Team settings.</p>'];
