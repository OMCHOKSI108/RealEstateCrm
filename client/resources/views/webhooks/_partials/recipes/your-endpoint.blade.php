<div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 8l-4 4l4 4"/><path d="M17 8l4 4l-4 4"/><path d="M14 4l-4 16"/></svg>
                    {{ __('Custom Webhook Integration') }}
                </h3>
            </div>
            <div class="card-body">
                <h4 class="mb-3">{{ __('Testing with cURL') }}</h4>
                <p class="text-secondary">{{ __('Test your webhook endpoint by simulating an RRRGroupCRM payload:') }}</p>
                <pre class="bg-dark text-light p-3 rounded"><code>curl -X POST https://your-endpoint.com/webhook \
  -H "Content-Type: application/json" \
  -H "X-Webhook-Signature: sha256=YOUR_SIGNATURE" \
  -H "X-Webhook-Event: lead.created" \
  -d '{
    "event": "lead.created",
    "timestamp": "{{ now()->toIso8601String() }}",
    "data": {
      "id": 1,
      "first_name": "Test",
      "last_name": "Lead",
      "email": "test@example.com",
      "status": "new"
    }
  }'</code></pre>

                <h4 class="mt-4 mb-3">{{ __('Payload Structure') }}</h4>
                <p class="text-secondary">{{ __('All webhook payloads follow this structure:') }}</p>
                <div class="table-responsive">
                    <table class="table table-vcenter">
                        <thead>
                            <tr>
                                <th>{{ __('Field') }}</th>
                                <th>{{ __('Type') }}</th>
                                <th>{{ __('Description') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td><code>event</code></td><td>string</td><td>{{ __('The event name (e.g., lead.created)') }}</td></tr>
                            <tr><td><code>timestamp</code></td><td>string</td><td>{{ __('ISO 8601 timestamp of when the event occurred') }}</td></tr>
                            <tr><td><code>data</code></td><td>object</td><td>{{ __('Event-specific data (varies by event type)') }}</td></tr>
                        </tbody>
                    </table>
                </div>

                <h4 class="mt-4 mb-3">{{ __('HTTP Headers') }}</h4>
                <div class="table-responsive">
                    <table class="table table-vcenter">
                        <thead>
                            <tr>
                                <th>{{ __('Header') }}</th>
                                <th>{{ __('Description') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td><code>Content-Type</code></td><td><code>application/json</code></td></tr>
                            <tr><td><code>X-Webhook-Event</code></td><td>{{ __('The event name') }}</td></tr>
                            <tr><td><code>X-Webhook-Signature</code></td><td>{{ __('HMAC-SHA256 signature (if secret is configured)') }}</td></tr>
                            <tr><td><code>User-Agent</code></td><td><code>RRRGroupCRM-Webhook/1.0</code></td></tr>
                        </tbody>
                    </table>
                </div>

                <h4 class="mt-4 mb-3">{{ __('HMAC Signature Verification') }}</h4>
                <p class="text-secondary">{{ __('If you set a webhook secret, RRRGroupCRM signs every payload with HMAC-SHA256. Verify the signature on your end to ensure the request is authentic.') }}</p>

                <div class="mb-3">
                    <h5>{{ __('PHP Example') }}</h5>
                    <pre class="bg-dark text-light p-3 rounded"><code>&lt;?php
$payload = file_get_contents('php://input');
$secret = 'your-webhook-secret';
$signature = $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '';

// Compute expected signature
$expected = 'sha256=' . hash_hmac('sha256', $payload, $secret);

// Constant-time comparison to prevent timing attacks
if (!hash_equals($expected, $signature)) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid signature']);
    exit;
}

// Signature valid — process the webhook
$data = json_decode($payload, true);
$event = $data['event'];
// ... handle event ...</code></pre>
                </div>

                <div>
                    <h5>{{ __('Node.js Example') }}</h5>
                    <pre class="bg-dark text-light p-3 rounded"><code>const crypto = require('crypto');
const express = require('express');
const app = express();

app.post('/webhook', express.json({ verify: (req, res, buf) => {
    req.rawBody = buf;
}}), (req, res) => {
    const secret = 'your-webhook-secret';
    const signature = req.headers['x-webhook-signature'] || '';

    // Compute expected signature
    const expected = 'sha256=' + crypto
        .createHmac('sha256', secret)
        .update(req.rawBody)
        .digest('hex');

    // Constant-time comparison
    if (!crypto.timingSafeEqual(
        Buffer.from(expected),
        Buffer.from(signature)
    )) {
        return res.status(401).json({ error: 'Invalid signature' });
    }

    // Signature valid — process the webhook
    const { event, data } = req.body;
    console.log(`Received ${event}:`, data);

    res.status(200).json({ received: true });
});</code></pre>
                </div>
            </div>
        </div>