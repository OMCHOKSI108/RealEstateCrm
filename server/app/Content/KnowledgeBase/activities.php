<?php

return ['slug' => 'activities', 'title' => __('Logging Activities'), 'summary' => __('Track calls, emails, meetings, and notes for every lead and deal.'), 'tags' => ['activities', 'calls', 'SMS', \App\Support\Constants::ENUM_EMAIL, \App\Support\Constants::ENUM_NOTES, 'meetings'], 'body' => '<h3>What Are Activities?</h3>
<p>Activities are the chronological record of all interactions with leads and deals. They form the communication history and feed into motivation scoring and AI analysis.</p>

<h3>Activity Types</h3>
<table>
<thead><tr><th>Type</th><th>Description</th><th>Use When</th></tr></thead>
<tbody>
<tr><td><strong>Call</strong></td><td>Phone call record</td><td>Logging inbound/outbound phone calls</td></tr>
<tr><td><strong>SMS</strong></td><td>Text message record</td><td>Logging text conversations</td></tr>
<tr><td><strong>Email</strong></td><td>Email correspondence</td><td>Logging sent/received emails</td></tr>
<tr><td><strong>Meeting</strong></td><td>In-person or virtual meeting</td><td>Logging appointments, property viewings</td></tr>
<tr><td><strong>Note</strong></td><td>Internal note</td><td>Recording observations, reminders, internal comments</td></tr>
<tr><td><strong>Site Visit</strong></td><td>Property inspection</td><td>Logging property visits, condition assessments</td></tr>
</tbody>
</table>

<h3>Logging an Activity</h3>
<p>From a lead or deal detail page:</p>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Click <strong>Log Activity</strong> in the activity section</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Select the activity type</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Enter a description of what happened</div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">Optionally set the date/time (defaults to now)</div></div>
<div class="kb-step"><span class="kb-step-num">5</span><div class="kb-step-content">Click <strong>Save</strong></div></div>

<h3>AI-Powered Follow-Ups</h3>
<p>With AI enabled, you get smart follow-up tools on every lead:</p>
<ul>
<li><strong>Draft Follow-Up</strong> &mdash; AI analyzes all activities and generates a personalized follow-up script (SMS, email, or voicemail)</li>
<li><strong>Summarize Notes</strong> &mdash; AI reads all activities and produces a concise summary of the lead\'s situation</li>
<li><strong>Objection Responses</strong> &mdash; AI suggests responses to common ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client objections' : 'seller objections') . '</li>
</ul>'];
