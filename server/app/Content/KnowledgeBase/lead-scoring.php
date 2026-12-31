<?php

return ['slug' => 'lead-scoring', 'title' => __('Motivation Scoring'), 'summary' => __('How the motivation score works and how AI can enhance it.'), 'tags' => ['scoring', 'motivation', 'priority', 'AI'], 'body' => '<h3>What Is Motivation Scoring?</h3>
<p>Every lead has a <strong>motivation score</strong> from 0 to 100 that indicates how likely the ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client is to move forward with a transaction' : 'seller is to accept a deal') . '. Higher scores mean higher motivation and should be prioritized.</p>

<h3>Score Factors</h3>
<p>The score is calculated from multiple signals:</p>
<table>
<thead><tr><th>Factor</th><th>Impact</th></tr></thead>
<tbody>
<tr><td>Property condition</td><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Properties needing updates may indicate urgency' : 'Higher score for distressed properties') . '</td></tr>
<tr><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client urgency / timeline' : 'Seller urgency / timeline') . '</td><td>Tight timelines increase score</td></tr>
<tr><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Transaction readiness signals' : 'Financial distress signals') . '</td><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Pre-approval, listing agreement signed, etc.' : 'Pre-foreclosure, tax liens, divorce, etc.') . '</td></tr>
<tr><td>Number of activities logged</td><td>More engagement = higher score</td></tr>
<tr><td>Response to outreach</td><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Clients who respond score higher' : 'Sellers who respond score higher') . '</td></tr>
<tr><td>Time on market</td><td>Longer listed = higher motivation</td></tr>
</tbody>
</table>

<h3>AI-Powered Scoring</h3>
<p>With AI enabled (<strong>Settings &gt; AI</strong>), you get enhanced scoring that analyzes:</p>
<ul>
<li>All activity notes and conversation transcripts</li>
<li>Property signals and comparables</li>
<li>Behavioral patterns and engagement level</li>
<li>Contextual factors from lead details</li>
</ul>
<p>Click <strong>AI Score</strong> on any lead\'s detail page to generate an AI-powered motivation assessment with an explanation of the scoring rationale.</p>

<h3>Using Scores Effectively</h3>
<ul>
<li><strong>70-100 (Hot)</strong> &mdash; Priority follow-up. These leads are most likely to close. Highlighted in the leads list.</li>
<li><strong>40-69 (Warm)</strong> &mdash; Nurture with regular follow-ups and sequences.</li>
<li><strong>0-39 (Cold)</strong> &mdash; Low motivation. Keep in drip sequences for long-term nurturing.</li>
</ul>'];
