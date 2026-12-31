<?php

return ['slug' => 'sequences', 'title' => __('Drip Sequences'), 'summary' => __('Automate multi-step follow-up campaigns that run on autopilot.'), 'tags' => ['sequences', 'drip', 'automation', 'follow-up', 'campaigns'], 'body' => '<h3>What Are Sequences?</h3>
<p>Sequences are automated multi-step follow-up campaigns. Once a lead is enrolled, the system executes each step automatically on schedule &mdash; so you never forget to follow up.</p>

<h3>Creating a Sequence</h3>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Go to <strong>Sequences</strong> in the sidebar and click <strong>Create Sequence</strong></div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Give it a name (e.g., "New Lead 7-Day Follow-Up")</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Add steps. Each step has:
    <ul>
        <li><strong>Type</strong> &mdash; SMS, Email, Call, or Task (reminder to call)</li>
        <li><strong>Delay</strong> &mdash; Days to wait after the previous step (e.g., 1, 3, 7)</li>
        <li><strong>Content</strong> &mdash; The message template or script to use</li>
    </ul>
</div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">If AI is enabled, click <strong>AI Generate Steps</strong> to auto-create a complete sequence with optimized timing and personalized scripts.</div></div>

<h4>Example Sequence</h4>
' . (\App\Services\BusinessModeService::isRealEstate() ? '<table>
<thead><tr><th>Step</th><th>Day</th><th>Type</th><th>Content</th></tr></thead>
<tbody>
<tr><td>1</td><td>0</td><td>SMS</td><td>"Hi {name}, thank you for your inquiry about {address}. I\'d love to schedule a time to chat."</td></tr>
<tr><td>2</td><td>2</td><td>Call</td><td>Follow-up call to discuss needs and timeline</td></tr>
<tr><td>3</td><td>5</td><td>Email</td><td>Market update email with comparable listings</td></tr>
<tr><td>4</td><td>10</td><td>SMS</td><td>"Just checking in &mdash; would you like to schedule a consultation?"</td></tr>
<tr><td>5</td><td>21</td><td>Email</td><td>Final follow-up with recent success stories</td></tr>
</tbody>
</table>' : '<table>
<thead><tr><th>Step</th><th>Day</th><th>Type</th><th>Content</th></tr></thead>
<tbody>
<tr><td>1</td><td>0</td><td>SMS</td><td>"Hi {name}, I saw your property at {address}. Are you still interested in selling?"</td></tr>
<tr><td>2</td><td>2</td><td>Call</td><td>Follow-up call script</td></tr>
<tr><td>3</td><td>5</td><td>Email</td><td>Value proposition email with comparable sales</td></tr>
<tr><td>4</td><td>10</td><td>SMS</td><td>"Just checking in &mdash; would you like to discuss an offer?"</td></tr>
<tr><td>5</td><td>21</td><td>Email</td><td>Final follow-up with testimonials</td></tr>
</tbody>
</table>') . '

<h3>Enrolling Leads</h3>
<p>From any lead\'s detail page, click <strong>Enroll in Sequence</strong> and select which sequence to use. The first step executes immediately (or on Day 0), then subsequent steps follow the defined delays.</p>

<h3>How Processing Works</h3>
<p>The scheduled command <code>sequences:process</code> runs daily and:</p>
<ul>
<li>Checks all active enrollments for pending steps</li>
<li>Executes steps whose delay has elapsed</li>
<li>Logs the action as an activity on the lead</li>
<li>Advances to the next step</li>
</ul>

<h3>Automatic Unenrollment</h3>
<p>Leads are automatically removed from sequences when:</p>
<ul>
<li>They complete all steps</li>
<li>Their status changes to Closed Won, Closed Lost, or DNC</li>
<li>They are manually unenrolled by an agent</li>
</ul>'];
