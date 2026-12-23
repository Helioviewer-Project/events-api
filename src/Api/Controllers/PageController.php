<?php

namespace Helioviewer\EventsApi\Api\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Helioviewer\EventsApi\Events\EventTypes;

class PageController extends Controller
{
    /**
     * Show stats HTML page
     */
    public function statsPage(Request $request, Response $response): Response
    {
        // Read and serve the HTML file
        $htmlPath = __DIR__ . '/../../../public/stats.html';

        if (!file_exists($htmlPath)) {
            return $this->error($response, 'Stats page not found', 404);
        }

        $html = file_get_contents($htmlPath);
        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html');
    }

    /**
     * Show implementation plan page
     */
    public function planPage(Request $request, Response $response): Response
    {
        $htmlPath = __DIR__ . '/../../../public/plan.html';

        if (!file_exists($htmlPath)) {
            return $this->error($response, 'Plan page not found', 404);
        }

        $html = file_get_contents($htmlPath);
        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html');
    }

    /**
     * Show home page
     */
    public function home(Request $request, Response $response): Response
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <title>Helioviewer Events API</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            padding: 20px;
        }
        .header-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 10px;
        }
        .logo {
            width: 60px;
            height: 60px;
        }
        header h1 {
            font-size: 2.5rem;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            color: white;
        }
        .subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            color: white;
        }
        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        .nav-button {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.3s;
        }
        .nav-button:hover {
            background: rgba(255, 255, 255, 0.3);
            text-decoration: none;
        }
        .nav-button.active {
            background: rgba(255, 255, 255, 0.35);
            font-weight: bold;
        }
        .container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .page-title {
            color: #333;
            margin-bottom: 30px;
            margin-top: 0;
            border-bottom: none;
            padding-bottom: 0;
        }
        .version {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }
        h2 {
            color: #333;
            margin-top: 30px;
            border-bottom: 2px solid #e67e22;
            padding-bottom: 10px;
        }
        h3 {
            color: #333;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        a {
            color: #d35400;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        /* Details / Summary collapsible sections */
        details {
            background: #f8f9fa;
            border-radius: 8px;
            margin: 8px 0;
            border: 1px solid #e9ecef;
        }
        details[open] {
            border-color: #d35400;
        }
        summary {
            padding: 12px 16px;
            cursor: pointer;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            list-style: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        summary::-webkit-details-marker {
            display: none;
        }
        summary::before {
            content: "\25b6";
            font-size: 10px;
            color: #d35400;
            transition: transform 0.2s;
            flex-shrink: 0;
        }
        details[open] > summary::before {
            transform: rotate(90deg);
        }
        summary:hover {
            background: #e9ecef;
            border-radius: 8px;
        }
        .method-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 700;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: white;
            flex-shrink: 0;
        }
        .method-get {
            background: #888;
        }
        .method-post {
            background: #666;
        }
        .endpoint-path {
            flex-grow: 1;
        }
        .endpoint-desc {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 400;
            color: #666;
            font-size: 13px;
        }
        .endpoint-detail {
            padding: 16px;
            border-top: 1px solid #e9ecef;
        }
        .endpoint-detail p {
            margin: 8px 0;
            color: #555;
            font-size: 14px;
            line-height: 1.6;
        }
        .param-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 13px;
        }
        .param-table th {
            background: #e9ecef;
            padding: 8px 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
        }
        .param-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #e9ecef;
        }
        .param-table code {
            background: #fff3e0;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 12px;
        }
        /* Code block styling */
        pre {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 16px;
            border-radius: 6px;
            overflow-x: auto;
            margin: 10px 0;
            font-size: 13px;
            line-height: 1.5;
        }
        pre code {
            background: none;
            padding: 0;
            color: inherit;
            font-size: inherit;
        }
        /* Syntax highlighting classes */
        .kw { color: #c586c0; }
        .fn { color: #dcdcaa; }
        .str { color: #ce9178; }
        .cmt { color: #6a9955; }
        .num { color: #b5cea8; }
        /* Timestamp format table */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 13px;
        }
        .info-table th {
            background: #e9ecef;
            padding: 8px 12px;
            text-align: left;
        }
        .info-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #e9ecef;
        }
        .info-table code {
            background: #fff3e0;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <header>
            <div class="header-content">
                <img src="https://helioviewer-project.github.io/event-tree/helioviewer-logo.png" alt="Helioviewer Logo" class="logo">
                <h1>Helioviewer Events API</h1>
            </div>
            <div class="subtitle">Solar Event Data Platform</div>
            <div class="nav-buttons">
                <a href="/" class="nav-button active">Home</a>
                <a href="/stats" class="nav-button">Statistics Dashboard</a>
                <a href="/active-regions" class="nav-button">Active Regions</a>
                <a href="/api-docs" class="nav-button">OpenAPI</a>
            </div>
        </header>

        <div class="container">
            <h2 class="page-title">API Documentation</h2>
            <p class="version">Version 2.0</p>

            <p>Welcome to the Helioviewer Events API. This API provides access to solar event data from multiple sources.</p>

            <details style="background: white; border: 1px solid #e9ecef; margin-top: 20px;">
                <summary style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-weight: 600; color: #333;">Supported Sources &amp; Timestamp Formats</summary>
                <div class="endpoint-detail">
                    <h3>Supported Sources</h3>
                    <table class="info-table">
                        <tr><th>Source</th><th>Description</th></tr>
                        <tr><td><code>CCMC</code></td><td>Community Coordinated Modeling Center (DONKI, FlareScoreboard)</td></tr>
                        <tr><td><code>HEK</code></td><td>Heliophysics Event Knowledgebase</td></tr>
                        <tr><td><code>WSA</code></td><td>Wang-Sheeley-Arge model forecasts (CCMC WSA dashboard): coronal-hole maps and magnetic-connectivity footpoints</td></tr>
                        <tr><td><code>RHESSI</code></td><td>Reuven Ramaty High Energy Solar Spectroscopic Imager</td></tr>
                    </table>
                    <p>Source names are case-insensitive in all endpoints.</p>

                    <h3>Accepted Timestamp Formats</h3>
                    <table class="info-table">
                        <tr><th>Format</th><th>Example</th></tr>
                        <tr><td>Unix timestamp</td><td><code>1705314645</code></td></tr>
                        <tr><td>ISO 8601 with microseconds &amp; timezone</td><td><code>2024-01-15T10:30:45.123456+00:00</code></td></tr>
                        <tr><td>ISO 8601 with milliseconds &amp; Z</td><td><code>2024-01-15T10:30:45.123Z</code></td></tr>
                        <tr><td>ISO 8601 with timezone</td><td><code>2024-01-15T10:30:45+00:00</code></td></tr>
                        <tr><td>ISO 8601 with Z</td><td><code>2024-01-15T10:30:45Z</code></td></tr>
                        <tr><td>ISO 8601 without timezone</td><td><code>2024-01-15T10:30:45</code></td></tr>
                        <tr><td>Space-separated</td><td><code>2024-01-15 10:30:45</code></td></tr>
                        <tr><td>PHP strtotime fallback</td><td><code>2024-01-15</code>, <code>now</code>, etc.</td></tr>
                    </table>
                </div>
            </details>

            <h2>Event Data</h2>

            <details>
                <summary>
                    <span class="method-badge method-get">GET</span>
                    <span class="endpoint-path">/api/v1/events/recents</span>
                    <span class="endpoint-desc">Recent events</span>
                </summary>
                <div class="endpoint-detail">
                    <p>Get the last 100 updated events with enhanced data.</p>
                    <pre><code><span class="kw">import</span> requests

response = requests.<span class="fn">get</span>(
    <span class="str">"https://events.helioviewer.org/api/v1/events/recents"</span>
)
events = response.<span class="fn">json</span>()</code></pre>
                    <p><strong>Example response:</strong></p>
                    <pre><code>[{
  "url": "https://events.helioviewer.org/api/v1/events/019d0c00-1985-...",
  "path": "CCMC&gt;&gt;Solar Flare Predictions&gt;&gt;ASSA",
  "start": "2025-06-03 00:00:00",
  "end": "2025-06-03 12:00:00",
  "hv_hpc_x": 37,
  "hv_hpc_y": -14,
  "label": "ASSA | AR 14099\nC: 26%\nM: 6%\nX: 1%",
  "coordinate_system": "stonyhurst",
  "regions": [{"organization": "NOAA", "external_id": "14099", ...}],
  "source_url": "https://events.helioviewer.org/api/v1/events/019d0c00-.../source",
  "views": [{"name": "Flare Prediction", "content": {"C": 0.26, "M": 0.06, ...}}],
  "link": {"url": "...", "text": "Helioviewer Events API JSON"}
}, ... <span class="cmt">// 100 events</span>]</code></pre>
                </div>
            </details>

            <details>
                <summary>
                    <span class="method-badge method-get">GET</span>
                    <span class="endpoint-path">/api/v1/events/{source}/observation/{timestamp}</span>
                    <span class="endpoint-desc">Events by observation time</span>
                </summary>
                <div class="endpoint-detail">
                    <p>Get events from a specific source active at a given observation time. For WSA and Solar Flare Predictions, only the newest forecast per path issued at or before the observation time is returned.</p>
                    <table class="param-table">
                        <tr><th>Parameter</th><th>Type</th><th>Description</th></tr>
                        <tr><td><code>source</code></td><td>path</td><td>Event source (CCMC, HEK, RHESSI, WSA)</td></tr>
                        <tr><td><code>timestamp</code></td><td>path</td><td>Observation time (any supported format)</td></tr>
                    </table>
                    <pre><code><span class="kw">import</span> requests

response = requests.<span class="fn">get</span>(
    <span class="str">"https://events.helioviewer.org/api/v1/events/HEK/observation/2025-03-15T12:00:00Z"</span>
)
events = response.<span class="fn">json</span>()</code></pre>
                    <p><strong>Example response:</strong></p>
                    <pre><code>[{
  "url": "https://events.helioviewer.org/api/v1/events/019c3d8f-0932-...",
  "path": "HEK&gt;&gt;Active Region&gt;&gt;HMI SHARP",
  "start": "2025-03-15 08:00:00",
  "end": "2025-03-15 12:00:00",
  "hv_hpc_x": -806.97,
  "hv_hpc_y": 440.01,
  "visible": true,
  "label": "HMI SHARP 12923",
  "coordinate_system": "helioprojective",
  "regions": [{"organization": "NOAA", "external_id": "14033", ...}],
  ...
}, ... <span class="cmt">// 49 events</span>]</code></pre>
                    <p><code>visible</code> says whether the event's center faces the observer at the requested time. An event that has rotated behind the limb is still returned, flagged <code>visible: false</code> — the client decides how to draw it. Far-side footprint vertices carry their own <code>"visible": false</code> beside <code>x</code>/<code>y</code>; front-side vertices have no such key, and a missing key always means visible.</p>
                </div>
            </details>

            <details>
                <summary>
                    <span class="method-badge method-get">GET</span>
                    <span class="endpoint-path">/api/v1/events/{uuid}</span>
                    <span class="endpoint-desc">Single event by UUID</span>
                </summary>
                <div class="endpoint-detail">
                    <p>Get a single event by its UUID with full details.</p>
                    <table class="param-table">
                        <tr><th>Parameter</th><th>Type</th><th>Description</th></tr>
                        <tr><td><code>uuid</code></td><td>path</td><td>Event UUID</td></tr>
                    </table>
                    <pre><code><span class="kw">import</span> requests

uuid = <span class="str">"019d0c00-1985-7131-84eb-24bc34a750ad"</span>
response = requests.<span class="fn">get</span>(
    <span class="str">f"https://events.helioviewer.org/api/v1/events/</span>{uuid}<span class="str">"</span>
)
event = response.<span class="fn">json</span>()</code></pre>
                    <p><strong>Example response:</strong></p>
                    <pre><code>{
  "url": "https://events.helioviewer.org/api/v1/events/019d0c00-1985-...",
  "path": "CCMC&gt;&gt;Solar Flare Predictions&gt;&gt;ASSA",
  "start": "2025-06-03 00:00:00",
  "peak": "2025-06-03 12:00:00",
  "end": "2025-06-03 12:00:00",
  "coordinate_time": "2025-06-03 00:00:00",
  "issue_time": "2025-06-03 00:00:00",
  "is_prediction": true,
  "hv_hpc_x": 37,
  "hv_hpc_y": -14,
  "label": "ASSA | AR 14099\nC: 26%\nM: 6%\nX: 1%",
  "coordinate_system": "stonyhurst",
  "regions": [{"organization": "NOAA", "external_id": "14099", ...}],
  "source_url": ".../source",
  "views": [{"name": "Flare Prediction", "content": {"C": 0.26, "M": 0.06, "X": 0.01, ...}}],
  "link": {"url": "...", "text": "Helioviewer Events API JSON"}
}</code></pre>
                </div>
            </details>

            <details>
                <summary>
                    <span class="method-badge method-get">GET</span>
                    <span class="endpoint-path">/api/v1/events/{uuid}/source</span>
                    <span class="endpoint-desc">Raw source data</span>
                </summary>
                <div class="endpoint-detail">
                    <p>Get the raw source data for an event (original data from the provider before normalization).</p>
                    <table class="param-table">
                        <tr><th>Parameter</th><th>Type</th><th>Description</th></tr>
                        <tr><td><code>uuid</code></td><td>path</td><td>Event UUID</td></tr>
                    </table>
                    <pre><code><span class="kw">import</span> requests

uuid = <span class="str">"019d0c00-1985-7131-84eb-24bc34a750ad"</span>
response = requests.<span class="fn">get</span>(
    <span class="str">f"https://events.helioviewer.org/api/v1/events/</span>{uuid}<span class="str">/source"</span>
)
source_data = response.<span class="fn">json</span>()</code></pre>
                    <p><strong>Example response</strong> (CCMC FlareScoreboard):</p>
                    <pre><code>{
  "start_window": "2025-06-03T00:00:00.000Z",
  "end_window": "2025-06-03T12:00:00.000Z",
  "issue_time": "2025-06-03T00:00:00.000Z",
  "C": 0.26,
  "M": 0.06,
  "CPlus": null,
  "MPlus": null,
  "X": 0.01,
  "NOAARegionId": null,
  "NOAALocationTime": null,
  "NOAALatitude": null,
  "NOAALongitude": null,
  "ModelRegionId": 2,
  "ModelLocationTime": "2025-06-03T00:00:00.000Z",
  "ModelLatitude": -13,
  "ModelLongitude": 37
}</code></pre>
                </div>
            </details>

            <h2>Active Regions</h2>

            <details>
                <summary>
                    <span class="method-badge method-get">GET</span>
                    <span class="endpoint-path">/api/v1/regions</span>
                    <span class="endpoint-desc">All regions</span>
                </summary>
                <div class="endpoint-detail">
                    <p>Get all active regions across all organizations. <code>event_count</code> is every linked event; <code>observed_count</code> and <code>prediction_count</code> split it into observed events (HEK, DONKI, RHESSI) and predictions (Solar Flare Predictions). Cached for 10 minutes.</p>
                    <pre><code><span class="kw">import</span> requests

response = requests.<span class="fn">get</span>(
    <span class="str">"https://events.helioviewer.org/api/v1/regions"</span>
)
data = response.<span class="fn">json</span>()
regions = data[<span class="str">"regions"</span>]</code></pre>
                    <p><strong>Example response:</strong></p>
                    <pre><code>{
  "regions": [{
    "id": 5783,
    "organization": "NOAA",
    "external_id": "14548",
    "event_count": 988,
    "observed_count": 21,
    "prediction_count": 967,
    "first_seen": "2026-10-14 16:55:03",
    "last_updated": "2026-10-14 16:55:03",
    "latest_event_start": "2026-10-14 00:00:00"
  }, ... <span class="cmt">// 3199 total regions</span>]
}</code></pre>
                </div>
            </details>

            <details>
                <summary>
                    <span class="method-badge method-get">GET</span>
                    <span class="endpoint-path">/api/v1/regions/{organization}/{external_id}</span>
                    <span class="endpoint-desc">Events for a region</span>
                </summary>
                <div class="endpoint-detail">
                    <p>Get events associated with a specific active region. Each event's <code>is_prediction</code> tells forecasts (Solar Flare Predictions) apart from observed events (HEK, DONKI, RHESSI); <code>region</code> counts both (<code>observed_count</code>, <code>prediction_count</code>). Cached for 10 minutes.</p>
                    <table class="param-table">
                        <tr><th>Parameter</th><th>Type</th><th>Description</th></tr>
                        <tr><td><code>organization</code></td><td>path</td><td>Region organization: NOAA or HARP</td></tr>
                        <tr><td><code>external_id</code></td><td>path</td><td>Region identifier (e.g., 14188)</td></tr>
                    </table>
                    <pre><code><span class="kw">import</span> requests

response = requests.<span class="fn">get</span>(
    <span class="str">"https://events.helioviewer.org/api/v1/regions/NOAA/14188"</span>
)
data = response.<span class="fn">json</span>()
region = data[<span class="str">"region"</span>]
events = data[<span class="str">"events"</span>]</code></pre>
                    <p><strong>Example response:</strong></p>
                    <pre><code>{
  "region": {
    "organization": "NOAA",
    "external_id": "14188",
    "event_count": 718,
    "observed_count": 91,
    "prediction_count": 627
  },
  "events": [{
    "url": "https://events.helioviewer.org/api/v1/events/019981d6-c0db-...",
    "path": "CCMC&gt;&gt;Solar Flare Predictions&gt;&gt;DAFFS",
    "start": "2025-08-31 23:54:00",
    "end": "2025-09-01 23:54:00",
    "issue_time": "2025-08-29 23:54:00",
    "is_prediction": true,
    "hv_hpc_x": 78,
    "hv_hpc_y": -9,
    "label": "DAFFS | AR 14188\nC+: 0.3%\nM+: 0.03%\nX: 0.06%",
    "coordinate_system": "stonyhurst",
    ...
  }, ... <span class="cmt">// 100 events total</span>]
}</code></pre>
                </div>
            </details>

            <h2>Helioviewer.org Integration</h2>

            <details>
                <summary>
                    <span class="method-badge method-get">GET</span>
                    <span class="endpoint-path">/helioviewer/events/{source}/observation/{timestamp}</span>
                    <span class="endpoint-desc">Legacy observation format</span>
                </summary>
                <div class="endpoint-detail">
                    <p>Get events active at a specific observation time, grouped by event type with nested detection method groups. Solar Flare Predictions return only the newest forecast per model issued at or before the observation time.</p>
                    <table class="param-table">
                        <tr><th>Parameter</th><th>Type</th><th>Description</th></tr>
                        <tr><td><code>source</code></td><td>path</td><td>Event source (CCMC, HEK, RHESSI) — WSA is not implemented on this legacy endpoint; use /api/v1/events/WSA/observation/{timestamp}</td></tr>
                        <tr><td><code>timestamp</code></td><td>path</td><td>Observation time (any supported format)</td></tr>
                    </table>
                    <pre><code><span class="kw">import</span> requests

response = requests.<span class="fn">get</span>(
    <span class="str">"https://events.helioviewer.org/helioviewer/events/HEK/observation/2025-03-15T12:00:00Z"</span>
)
data = response.<span class="fn">json</span>()</code></pre>
                    <p><strong>Example response:</strong></p>
                    <pre><code>[
  {
    "name": "Active Region",
    "pin": "AR",
    "groups": [{
      "name": "HMI SHARP",
      "contact": "turmon@jpl.nasa.gov",
      "data": [{
        "id": "019c3d8f-0932-...",
        "path": "HEK&gt;&gt;Active Region&gt;&gt;HMI SHARP",
        "start": "2025-03-15T08:00:00",
        "end": "2025-03-15T12:00:00",
        "hv_hpc_x": -806.97,
        "hv_hpc_y": 440.01,
        "visible": true,
        "label": "HMI SHARP 12923",
        ...
      }, ...]
    }]
  },
  ... <span class="cmt">// 31 event type groups</span>
]</code></pre>
                </div>
            </details>

            <details>
                <summary>
                    <span class="method-badge method-post">POST</span>
                    <span class="endpoint-path">/helioviewer/events/from/{from}/to/{to}</span>
                    <span class="endpoint-desc">Events by path prefixes</span>
                </summary>
                <div class="endpoint-detail">
                    <p>Get events matching path prefixes within a time range. Returns flat list with Helioviewer-specific fields; <code>hv_hpc_x</code>/<code>hv_hpc_y</code> are the arcsec snapshot at the event's own <code>coordinate_time</code>, and <code>hv_labels_formatted</code> holds the tooltip rows (HEK source fields, or the WSA view).</p>
                    <table class="param-table">
                        <tr><th>Parameter</th><th>Type</th><th>Description</th></tr>
                        <tr><td><code>from</code></td><td>path</td><td>Start time (Unix timestamp)</td></tr>
                        <tr><td><code>to</code></td><td>path</td><td>End time (Unix timestamp)</td></tr>
                        <tr><td><code>paths</code></td><td>body (JSON)</td><td>Array of event path prefixes; an entry ending in <code>&gt;&gt;&lt;uuid&gt;</code> selects that single event by id</td></tr>
                    </table>
                    <pre><code><span class="kw">import</span> requests

response = requests.<span class="fn">post</span>(
    <span class="str">"https://events.helioviewer.org/helioviewer/events/from/1741996800/to/1742083200"</span>,
    json={<span class="str">"paths"</span>: [<span class="str">"HEK&gt;&gt;Flare"</span>]}
)
data = response.<span class="fn">json</span>()</code></pre>
                    <p><strong>Example response:</strong></p>
                    <pre><code>{
  "paths": ["HEK&gt;&gt;Flare"],
  "from": 1741996800,
  "to": 1742083200,
  "count": 33,
  "events": [{
    "x": 1741999352000,
    "x2": 1741999592000,
    "y": 1,
    "event_starttime": "2025-03-15 00:42:32",
    "event_endtime": "2025-03-15 00:46:32",
    "event_peaktime": "2025-03-15 00:44:20",
    "hv_hpc_x": 345.6,
    "hv_hpc_y": 192,
    "event_type": "FL",
    "frm_name": "Flare Detective - Trigger Module",
    "concept": "Flare",
    "hv_labels_formatted": {"Peak Flux": "37.4 DN/sec/pixel"},
    ...
  }, ...]
}</code></pre>
                </div>
            </details>

            <details>
                <summary>
                    <span class="method-badge method-post">POST</span>
                    <span class="endpoint-path">/helioviewer/distributions/binsize/{binsize}/from/{from}/to/{to}</span>
                    <span class="endpoint-desc">Event count distributions</span>
                </summary>
                <div class="endpoint-detail">
                    <p>Get event count distributions aggregated into time buckets. Times in the response are UTC strings (<code>2025-03-15T00:00:00Z</code>).</p>
                    <table class="param-table">
                        <tr><th>Parameter</th><th>Type</th><th>Description</th></tr>
                        <tr><td><code>binsize</code></td><td>path</td><td>Bin size: <code>30m</code>, <code>1h</code>, <code>1d</code>, <code>1W</code> (week), <code>1M</code> (month), <code>1y</code></td></tr>
                        <tr><td><code>from</code></td><td>path</td><td>Start time, UTC (any supported timestamp format)</td></tr>
                        <tr><td><code>to</code></td><td>path</td><td>End time, UTC (any supported timestamp format)</td></tr>
                        <tr><td><code>paths</code></td><td>body (JSON)</td><td>Array of event path prefixes</td></tr>
                    </table>
                    <pre><code><span class="kw">import</span> requests

response = requests.<span class="fn">post</span>(
    <span class="str">"https://events.helioviewer.org/helioviewer/distributions/binsize/1d/from/2025-03-15T00:00:00Z/to/2025-03-18T00:00:00Z"</span>,
    json={<span class="str">"paths"</span>: [<span class="str">"HEK&gt;&gt;Flare"</span>, <span class="str">"CCMC&gt;&gt;DONKI&gt;&gt;CME"</span>]}
)
data = response.<span class="fn">json</span>()</code></pre>
                    <p><strong>Example response:</strong></p>
                    <pre><code>{
  "paths": ["HEK&gt;&gt;Flare", "CCMC&gt;&gt;DONKI&gt;&gt;CME"],
  "binsize": "1d",
  "from": "2025-03-15T00:00:00Z",
  "to": "2025-03-18T00:00:00Z",
  "event_types": ["CE", "FL"],
  "buckets": [
    {"start": "2025-03-15T00:00:00Z", "counts": {"CE": 9, "FL": 33}},
    {"start": "2025-03-16T00:00:00Z", "counts": {"CE": 13, "FL": 73}},
    {"start": "2025-03-17T00:00:00Z", "counts": {"CE": 16, "FL": 79}},
    {"start": "2025-03-18T00:00:00Z", "counts": {"CE": 16, "FL": 49}}
  ]
}</code></pre>
                </div>
            </details>

            <details>
                <summary>
                    <span class="method-badge method-post">POST</span>
                    <span class="endpoint-path">/helioviewer/events/frames_with_selections</span>
                    <span class="endpoint-desc">Batch observations by selections</span>
                </summary>
                <div class="endpoint-detail">
                    <p>Batch observations filtered by a flexible selections array of path prefixes. Static event data (arcsec snapshot base) sent once in <code>events</code>; each timestamp carries only that frame's <code>dx/dy</code> arcsec offset from it — client renders pin = center + (dx,dy). <code>footprint</code> is a list of polygons, shifted by the same delta.</p>
                    <table class="param-table">
                        <tr><th>Parameter</th><th>Type</th><th>Description</th></tr>
                        <tr><td><code>timestamps</code></td><td>body (JSON)</td><td>Array of datetime strings (max 150)</td></tr>
                        <tr><td><code>selections</code></td><td>body (JSON)</td><td>Array of path-prefix strings (max 200)</td></tr>
                    </table>
                    <pre><code><span class="kw">import</span> requests

response = requests.<span class="fn">post</span>(
    <span class="str">"https://events.helioviewer.org/helioviewer/events/frames_with_selections"</span>,
    json={
        <span class="str">"timestamps"</span>: [<span class="str">"2025-03-15 11:00:00"</span>, <span class="str">"2025-03-15 12:00:00"</span>],
        <span class="str">"selections"</span>: [<span class="str">"HEK&gt;&gt;Flare"</span>, <span class="str">"CCMC&gt;&gt;DONKI&gt;&gt;CME"</span>]
    }
)
data = response.<span class="fn">json</span>()</code></pre>
                    <p><strong>Example response:</strong></p>
                    <pre><code>{
  <span class="str">"events"</span>: {
    <span class="str">"019c3d8f-..."</span>: {
      <span class="str">"path"</span>: <span class="str">"HEK&gt;&gt;Flare&gt;&gt;SSW Latest Events"</span>,
      <span class="str">"label"</span>: <span class="str">"..."</span>, <span class="str">"start"</span>: <span class="str">"2025-03-15T11:50:00"</span>, <span class="str">"end"</span>: <span class="str">"2025-03-15T12:10:00"</span>,
      <span class="str">"hv_hpc_x"</span>: <span class="num">-123.4</span>, <span class="str">"hv_hpc_y"</span>: <span class="num">567.8</span>, <span class="str">"footprint"</span>: [[...]],
      <span class="str">"type"</span>: <span class="str">"FL"</span>, <span class="str">"pin"</span>: <span class="str">"FL"</span>
    }, ...
  },
  <span class="str">"timestamps"</span>: {
    <span class="str">"2025-03-15 11:00:00"</span>: {<span class="str">"019c3d8f-..."</span>: {<span class="str">"dx"</span>: <span class="num">4.4</span>, <span class="str">"dy"</span>: <span class="num">2.4</span>, <span class="str">"visible"</span>: <span class="kw">true</span>}, ...},
    <span class="str">"2025-03-15 12:00:00"</span>: { ... }
  }
}</code></pre>
                    <p>A selection matches every event whose path equals the prefix or starts with that prefix. Max 150 timestamps and 200 selections per request.</p>
                    <p><code>visible</code> is per frame: whether the event's center faces the observer at that timestamp, so a movie can fade a region as it rotates over the limb without re-fetching its footprint. Far-side vertices in the <code>events</code> footprint base carry their own <code>"visible": false</code>.</p>
                </div>
            </details>

            <h3 style="margin-top: 20px;">Interactive Tools</h3>
            <table class="info-table">
                <tr><th>Path</th><th>Description</th></tr>
                <tr><td><a href="/stats"><code>/stats</code></a></td><td>Statistics dashboard</td></tr>
                <tr><td><a href="/active-regions"><code>/active-regions</code></a></td><td>Active regions search tool: a region's observed events and predictions. <a href="/active-regions?organization=NOAA&amp;region=13664"><code>?organization=NOAA&amp;region=13664</code></a> opens with that search run; add <code>&amp;show=observed</code>, <code>&amp;show=predicted</code> or a type or model name (<code>&amp;show=ASSA</code>) to select that pill</td></tr>
                <tr><td><a href="/health"><code>/health</code></a></td><td>Health check: 200 when the database, stored source files, Redis, the coordinator and collection (an event updated in the last 6 hours) all pass, 500 when any fails; <code>checks</code> lists each check with <code>ok</code> and its time in ms</td></tr>
                <tr><td><a href="/api-docs"><code>/api-docs</code></a></td><td>OpenAPI reference with Swagger UI (<a href="/openapi.json">openapi.json</a>)</td></tr>
            </table>

            <h2>Documentation</h2>
            <p>For more information, visit the <a href="https://helioviewer.org" target="_blank">Helioviewer website</a>.</p>
        </div>
    </div>
</body>
</html>
HTML;

        $response->getBody()->write($html);
        return $response->withHeader('Content-Type', 'text/html');
    }

    /**
     * OpenAPI reference: Swagger UI rendered inside the site's own header,
     * navigation and card, reading public/openapi.json.
     */
    public function openApiPage(Request $request, Response $response): Response
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <title>OpenAPI - Helioviewer Events API</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.17.14/swagger-ui.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .main-container { max-width: 1200px; margin: 0 auto; }
        header { text-align: center; color: white; margin-bottom: 30px; padding: 20px; }
        .header-content { display: flex; align-items: center; justify-content: center; gap: 20px; margin-bottom: 10px; }
        .logo { width: 60px; height: 60px; }
        header h1 { font-size: 2.5rem; margin: 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); color: white; }
        .subtitle { font-size: 1.1rem; opacity: 0.9; color: white; }
        .nav-buttons { display: flex; justify-content: center; gap: 15px; margin-top: 20px; flex-wrap: wrap; }
        .nav-button { display: inline-block; background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; transition: background 0.3s; }
        .nav-button:hover { background: rgba(255,255,255,0.3); }
        .nav-button.active { background: rgba(255,255,255,0.35); font-weight: bold; }
        .container { background: white; border-radius: 12px; padding: 30px 30px 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }

        /* Swagger UI, in the site's theme */
        .swagger-ui, .swagger-ui .info .title, .swagger-ui .opblock-tag, .swagger-ui .opblock .opblock-summary-description,
        .swagger-ui .model-title, .swagger-ui table thead tr th, .swagger-ui .parameter__name, .swagger-ui .btn {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .swagger-ui .wrapper { padding: 0; max-width: none; }
        .swagger-ui .info { margin: 0 0 20px; }
        /* titles: the same as "Latest Regions" on the Active Regions page */
        .swagger-ui .info .title, .swagger-ui .opblock-tag {
            font-size: 1.5rem; font-weight: bold; color: #333;
            border-bottom: 2px solid #e67e22; padding: 0 0 10px; margin: 30px 0 20px;
        }
        .swagger-ui .information-container { display: none; }   /* spec URL, description, licence: not shown */
        .swagger-ui .info .title small { background: #888; }
        .swagger-ui .info a, .swagger-ui a.nostyle, .swagger-ui .info .link { color: #d35400; }
        .swagger-ui .scheme-container { display: none; }      /* one fixed server: no selector */
        .swagger-ui .opblock-tag a.nostyle, .swagger-ui .opblock-tag a.nostyle span { color: #333; }
        .swagger-ui .opblock-tag small { color: #666; font-size: 13px; font-weight: 400; }
        .swagger-ui .opblock-tag svg { fill: #333; }
        /* endpoint rows: the same as the home page's collapsible endpoints */
        .swagger-ui .opblock,
        .swagger-ui .opblock.opblock-get, .swagger-ui .opblock.opblock-post {
            background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; box-shadow: none; margin: 8px 0;
        }
        .swagger-ui .opblock.is-open { border-color: #d35400; }
        .swagger-ui .opblock .opblock-summary,
        .swagger-ui .opblock.opblock-get .opblock-summary, .swagger-ui .opblock.opblock-post .opblock-summary {
            border: none; padding: 8px 12px;
        }
        .swagger-ui .opblock .opblock-summary:hover { background: #e9ecef; border-radius: 8px; }
        /* method badges: the same as .method-badge on the home page */
        .swagger-ui .opblock .opblock-summary-method {
            background: #888; color: white; border-radius: 4px; padding: 2px 8px; min-width: 0;
            font-size: 12px; font-weight: 700; text-shadow: none;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .swagger-ui .opblock.opblock-get .opblock-summary-method { background: #888; }   /* .method-get */
        .swagger-ui .opblock.opblock-post .opblock-summary-method { background: #666; }  /* .method-post */
        .swagger-ui .opblock .opblock-summary-path, .swagger-ui .opblock .opblock-summary-path a {
            font-family: 'Courier New', monospace; font-size: 14px; font-weight: 600; color: #333;
        }
        .swagger-ui .opblock .opblock-summary-description { color: #666; font-size: 13px; }
        /* buttons and form fields: the same as the Active Regions search form */
        .swagger-ui .btn {
            background: #e67e22; color: white; border: none; border-radius: 6px;
            padding: 10px 20px; font-size: 14px; font-weight: normal; box-shadow: none; cursor: pointer;
        }
        .swagger-ui .btn:hover { background: #c0392b; box-shadow: none; }
        .swagger-ui .btn.execute { padding: 12px 24px; }
        .swagger-ui .btn.cancel, .swagger-ui .btn.btn-clear { background: #7f8c8d; }
        .swagger-ui .btn.cancel:hover, .swagger-ui .btn.btn-clear:hover { background: #5d6d6e; }
        .swagger-ui .btn-group { gap: 10px; padding: 20px 0; }
        .swagger-ui .btn-group .btn { border-radius: 6px; }
        .swagger-ui input[type="text"], .swagger-ui input[type="number"], .swagger-ui input[type="email"],
        .swagger-ui textarea, .swagger-ui select, .swagger-ui .parameters-col_description input {
            width: 100%; max-width: 420px; padding: 10px; border: 1px solid #ddd; border-radius: 4px;
            font-size: 14px; background: white; box-shadow: none; font-family: inherit;
        }
        .swagger-ui textarea { max-width: none; min-height: 120px; font-family: 'Courier New', monospace; }
        .swagger-ui select { padding: 8px 10px; }
        .swagger-ui input:focus, .swagger-ui textarea:focus, .swagger-ui select:focus { outline: none; border-color: #e67e22; }
        .swagger-ui .opblock .opblock-section-header { background: #f8f9fa; box-shadow: none; border-radius: 6px 6px 0 0; }
        .swagger-ui .opblock-body { background: white; border-radius: 0 0 8px 8px; }
        .swagger-ui .parameters-container, .swagger-ui .responses-wrapper { background: #f8f9fa; }
        .swagger-ui .parameter__name.required::after { color: #c0392b; }
        .swagger-ui .opblock-control-arrow, .swagger-ui .expand-operation svg { fill: #2c3e50; }
        .swagger-ui section.models { border-color: #e9ecef; border-radius: 8px; }
        .swagger-ui .topbar { display: none; }
        .page-title { color: #333; margin-bottom: 30px; }
        .spec-link { color: #666; font-size: 13px; margin-bottom: 10px; }
        .spec-link a { color: #d35400; }
    </style>
</head>
<body>
    <div class="main-container">
        <header>
            <div class="header-content">
                <img src="https://helioviewer-project.github.io/event-tree/helioviewer-logo.png" alt="Helioviewer Logo" class="logo">
                <h1>Helioviewer Events API</h1>
            </div>
            <div class="subtitle">OpenAPI Reference</div>
            <div class="nav-buttons">
                <a href="/" class="nav-button">Home</a>
                <a href="/stats" class="nav-button">Statistics Dashboard</a>
                <a href="/active-regions" class="nav-button">Active Regions</a>
                <a href="/api-docs" class="nav-button active">OpenAPI</a>
            </div>
        </header>
        <div class="container">
            <h2 class="page-title">OpenAPI Reference</h2>
            <p class="spec-link">Machine-readable spec: <a href="/openapi.json">openapi.json</a> (OpenAPI 3.0)</p>
            <div id="swagger"></div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.17.14/swagger-ui-bundle.js"></script>
    <script>
        SwaggerUIBundle({ url: '/openapi.json', dom_id: '#swagger', deepLinking: true, docExpansion: 'list', defaultModelsExpandDepth: 0 });
    </script>
</body>
</html>
HTML;
        $response->getBody()->write($html);
        return $response->withHeader('Content-Type', 'text/html');
    }

    /**
     * Show predictions search page
     */
    public function predictionsPage(Request $request, Response $response): Response
    {
        $eventTypes = json_encode((new EventTypes())->names());
        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <title>Active Regions Search - Helioviewer Events API</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            padding: 20px;
        }
        .header-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 10px;
        }
        .logo {
            width: 60px;
            height: 60px;
        }
        header h1 {
            font-size: 2.5rem;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            color: white;
        }
        .subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            color: white;
        }
        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        .nav-button {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.3s;
        }
        .nav-button:hover {
            background: rgba(255, 255, 255, 0.3);
            text-decoration: none;
            color: white;
        }
        .nav-button.active {
            background: rgba(255, 255, 255, 0.35);
            font-weight: bold;
        }
        .container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .page-title {
            color: #333;
            margin-bottom: 15px;
        }
        .search-form {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
        }
        .search-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .search-bar .radio-group {
            margin-top: 0;
            gap: 6px;
        }
        .search-bar input[type="text"] {
            flex: 1 1 200px;
            width: auto;
            min-width: 0;
            font-size: 15px;
        }
        .search-bar .radio-item {
            padding: 7px 12px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
        }
        .radio-item {
            display: flex;
            align-items: center;
            background: white;
            padding: 8px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .radio-item:hover {
            border-color: #e67e22;
            background: #fdebd0;
        }
        .radio-item input[type="radio"] {
            margin-right: 8px;
            cursor: pointer;
        }
        .radio-item.selected {
            border-color: #e67e22;
            background: #fad7a0;
        }
        .radio-item label {
            margin: 0;
            cursor: pointer;
            font-weight: normal;
        }
        button {
            background: #e67e22;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background: #c0392b;
        }
        .results {
            margin-top: 30px;
        }
        .result-item {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 6px;
            border-left: 4px solid #e67e22;
        }
        .result-header {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .result-meta {
            color: #666;
            font-size: 12px;
        }
        .table-wrap {
            overflow-x: auto;
            margin-bottom: 10px;
        }
        .events-table {
            margin-bottom: 0;
        }
        .events-table th {
            padding: 10px 12px;
            white-space: nowrap;
        }
        .events-table td {
            padding: 8px 12px;
            vertical-align: top;
        }
        .events-table.observed th {
            border-bottom-color: #27ae60;
        }
        .events-table.forecast th {
            background: #fef5e7;
            border-bottom-color: #f39c12;
        }
        .events-table .nowrap {
            white-space: nowrap;
        }
        .coord-system {
            display: inline-block;
            margin-left: 4px;
            padding: 1px 6px;
            border-radius: 4px;
            background: #e8eef5;
            color: #2c3e50;
            font-size: 12px;
            font-weight: 600;
        }
        .position {
            text-decoration: none;
            cursor: help;
        }
        .badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 10px;
            margin-right: 6px;
            vertical-align: middle;
        }
        .badge-observed {
            background: #d5f5e3;
            color: #1e8449;
        }
        .badge-forecast {
            background: #fdebd0;
            color: #b9770e;
        }
        .region-summary {
            color: #555;
            margin: 5px 0 15px 0;
        }
        .chips {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }
        .chip-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .chip-divider {
            width: 1px;
            align-self: stretch;
            min-height: 24px;
            background: #ccc;
            margin: 0 6px;
        }
        .chip {
            background: white;
            color: #333;
            border: 2px solid #e0e0e0;
            padding: 5px 12px;
            border-radius: 16px;
            font-size: 13px;
        }
        .chip:hover {
            background: #fdebd0;
            border-color: #e67e22;
        }
        .chip.active {
            background: #fad7a0;
            border-color: #e67e22;
        }
        .chip.chip-observed {
            background: #a9dfbf;
            color: #145a32;
            border-color: #27ae60;
            font-weight: 600;
        }
        .chip.chip-observed:hover {
            background: #82e0aa;
        }
        .chip.chip-observed.active {
            background: #1e8449;
            color: white;
            border-color: #145a32;
        }
        .chip.chip-forecast {
            background: #f8c471;
            color: #6e2c00;
            border-color: #d68910;
            font-weight: 600;
        }
        .chip.chip-forecast:hover {
            background: #f5b041;
        }
        .chip.chip-forecast.active {
            background: #ca6f1e;
            color: white;
            border-color: #a04000;
        }
        .kind-title {
            font-size: 1.2rem;
            color: #333;
            margin: 25px 0 10px 0;
        }
        .kind-note {
            color: #666;
            font-size: 13px;
            margin-bottom: 10px;
        }
        .loading {
            text-align: center;
            color: #666;
            padding: 20px;
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #c33;
        }
        .section-title {
            font-size: 1.5rem;
            margin: 30px 0 20px 0;
            color: #333;
            border-bottom: 2px solid #e67e22;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            background: #e9ecef;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #dee2e6;
        }
        tr:hover {
            background: #fff;
        }
        .count-link {
            color: inherit;
            text-decoration: none;
        }
        .count-link:hover {
            text-decoration: underline;
        }
        .json-link {
            color: #95a5a6;
            font-size: 11px;
            margin-left: 6px;
            text-decoration: none;
        }
        .json-link:hover {
            color: #3498db;
            text-decoration: underline;
        }
        @media (max-width: 640px) {
            body {
                padding: 10px;
            }
            header {
                padding: 10px;
                margin-bottom: 15px;
            }
            header h1 {
                font-size: 1.6rem;
            }
            .logo {
                width: 40px;
                height: 40px;
            }
            .nav-buttons {
                flex-wrap: wrap;
                gap: 8px;
            }
            .nav-button {
                padding: 8px 12px;
                font-size: 14px;
            }
            .container {
                padding: 16px;
            }
            .search-bar .radio-group {
                width: 100%;
            }
            .search-bar .radio-item {
                flex: 1;
                justify-content: center;
            }
            table {
                font-size: 14px;
            }
            th, td, .events-table th, .events-table td {
                padding: 6px 8px;
            }
        }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #e67e22;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <header>
            <div class="header-content">
                <img src="https://helioviewer-project.github.io/event-tree/helioviewer-logo.png" alt="Helioviewer Logo" class="logo">
                <h1>Helioviewer Events API</h1>
            </div>
            <div class="subtitle">Active Regions Search</div>
            <div class="nav-buttons">
                <a href="/" class="nav-button">Home</a>
                <a href="/stats" class="nav-button">Statistics Dashboard</a>
                <a href="/active-regions" class="nav-button active">Active Regions</a>
                <a href="/api-docs" class="nav-button">OpenAPI</a>
            </div>
        </header>

        <div class="container">
            <h2 class="page-title">Search Solar Active Regions</h2>

        <div class="search-form">
            <form id="searchForm" class="search-bar">
                <div class="radio-group" role="radiogroup" aria-label="Organization">
                    <div class="radio-item">
                        <input type="radio" id="org_all" name="organization" value="" checked>
                        <label for="org_all">All</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="org_noaa" name="organization" value="NOAA">
                        <label for="org_noaa">NOAA</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="org_harp" name="organization" value="HARP">
                        <label for="org_harp">HARP</label>
                    </div>
                </div>
                <input type="text" id="region_id" name="region_id" list="region_options" inputmode="numeric" autocomplete="off" aria-label="Region number" placeholder="Region number, e.g. 13664">
                <datalist id="region_options"></datalist>
                <button type="submit">Search</button>
            </form>
        </div>

            <div id="results" class="results"></div>

            <h2 class="section-title">Latest Regions</h2>
            <div id="tablesLoading" class="loading">
                <div class="spinner"></div>
                <p>Loading regions...</p>
            </div>
            <div id="tablesContent" style="display: none;">
                <div class="table-wrap"><table class="events-table">
                    <thead>
                        <tr>
                            <th>Region</th>
                            <th>Latest Event</th>
                            <th>Observed Events</th>
                            <th>Predictions</th>
                        </tr>
                    </thead>
                    <tbody id="latestRegionsBody"></tbody>
                </table></div>

                <h2 class="section-title">Regions by Most Events</h2>
                <div class="table-wrap"><table class="events-table">
                    <thead>
                        <tr>
                            <th>Region</th>
                            <th>Latest Event</th>
                            <th>Observed Events</th>
                            <th>Predictions</th>
                        </tr>
                    </thead>
                    <tbody id="topRegionsBody"></tbody>
                </table></div>
            </div>
        </div>
    </div>

    <script>
        // Add visual feedback for radio button selection
        document.querySelectorAll('.radio-item').forEach(item => {
            item.addEventListener('click', function() {
                // Remove selected class from all items
                document.querySelectorAll('.radio-item').forEach(i => i.classList.remove('selected'));
                // Add selected class to clicked item
                this.classList.add('selected');
                // Check the radio button
                this.querySelector('input[type="radio"]').checked = true;
            });
        });

        // Set initial selected state
        document.querySelector('.radio-item input:checked').closest('.radio-item').classList.add('selected');

        document.getElementById('searchForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            let organization = document.querySelector('input[name="organization"]:checked').value;
            let regionId = document.getElementById('region_id').value;
            // A picked suggestion reads "NOAA 13664 · 470 observed · 884 predicted"
            const named = regionId.trim().match(/^(NOAA|HARP)\s+(\S+)/i);
            if (named) {
                organization = named[1].toUpperCase();
                regionId = named[2];
                document.querySelector(`input[name="organization"][value="\${organization}"]`).closest('.radio-item').click();
                document.getElementById('region_id').value = regionId;
            }
            const resultsDiv = document.getElementById('results');
            document.getElementById('region_options').innerHTML = '';

            if (!regionId.trim()) {
                resultsDiv.innerHTML = '<div class="error">Please enter a region ID</div>';
                return;
            }

            const query = new URLSearchParams({ region: regionId.trim() });
            if (organization) {
                query.set('organization', organization);
            }
            if (pendingShow) {
                query.set('show', pendingShow);
            }
            saveHistory(query);
            lastSearch = `\${organization}|\${regionId.trim()}`;

            resultsDiv.innerHTML = '<div class="loading">Searching...</div>';

            try {
                // Build API URL
                let apiUrl;
                if (organization) {
                    apiUrl = `/api/v1/regions/\${organization}/\${encodeURIComponent(regionId)}`;
                } else {
                    // Try each organization if none specified
                    const orgs = ['NOAA', 'HARP'];
                    let results = [];

                    for (const org of orgs) {
                        try {
                            const response = await fetch(`/api/v1/regions/\${org}/\${encodeURIComponent(regionId)}`);
                            if (response.ok) {
                                const data = await response.json();
                                if (data.events && data.events.length > 0) {
                                    results.push({ organization: org, data: data });
                                }
                            }
                        } catch (err) {
                            console.log(`No results for \${org}`);
                        }
                    }

                    if (results.length === 0) {
                        resultsDiv.innerHTML = '<div class="error">No entries found for this region ID in any organization</div>';
                        return;
                    }

                    displayResults(results);
                    return;
                }

                const response = await fetch(apiUrl);

                if (!response.ok) {
                    if (response.status === 404) {
                        resultsDiv.innerHTML = `<div class="error">No entries found for \${organization} region \${regionId}</div>`;
                        return;
                    }
                    throw new Error(`HTTP \${response.status}: \${response.statusText}`);
                }

                const data = await response.json();
                displayResults([{ organization: organization, data: data }]);

            } catch (error) {
                resultsDiv.innerHTML = `<div class="error">Error: \${error.message}</div>`;
            }
        });

        // ?show= is observed, predicted or a type/model name; each selects that pill
        const SHOW_FILTERS = { observed: 'kind:observed', predicted: 'kind:forecast' };
        let pendingShow = null;
        let lastSearch = null;
        let replaceNextHistory = false;

        function filterFor(show) {
            return show ? (SHOW_FILTERS[show] || `cat:\${show}`) : 'all';
        }

        function showFor(filter) {
            return Object.keys(SHOW_FILTERS).find(k => SHOW_FILTERS[k] === filter) || (filter.startsWith('cat:') ? filter.slice(4) : null);
        }

        // Each search or pill is a browser history entry, so Back returns to it
        function saveHistory(query) {
            const url = `?\${query}`;
            if (replaceNextHistory || url === location.search) {
                history.replaceState(null, '', url);
            } else {
                history.pushState(null, '', url);
            }
            replaceNextHistory = false;
        }

        function esc(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]));
        }

        // API v1 times are UTC strings "YYYY-MM-DD HH:MM:SS"
        function utc(value) {
            return value ? `\${String(value).slice(0, 16)} UTC` : 'N/A';
        }

        // "Flare", "Active Region", "DONKI CME", or the model name for a forecast
        // Event type code => name (EventTypes::names())
        const EVENT_TYPES = {$eventTypes};

        function category(event) {
            const parts = (event.path || '').split('>>');
            if (event.is_prediction) {
                return parts[parts.length - 1] || 'Prediction';
            }
            return EVENT_TYPES[event.type] || parts[1] || parts[0] || 'Other';
        }

        // "HEK HMI SHARP", "CCMC DONKI", "RHESSI"
        // "HEK HMI SHARP", "CCMC DONKI", "CCMC Flare Scoreboard"
        function sourceName(event) {
            const parts = (event.path || '').split('>>');
            switch (parts[0]) {
                case 'HEK': return `HEK \${parts[2] || ''}`.trim();
                case 'CCMC': return parts[1] === 'Solar Flare Predictions' ? 'CCMC Flare Scoreboard' : `CCMC \${parts[1] || ''}`.trim();
                default: return parts[0] || '';
            }
        }
        function hm(value) {
            return value ? esc(String(value).slice(0, 16)) : '';
        }
        function positionCell(event) {
            const system = {
                stonyhurst: ['HGS', 'Heliographic Stonyhurst (longitude, latitude in degrees)'],
                helioprojective: ['HPC', 'Helioprojective Cartesian (x, y in arcseconds from Earth)'],
                carrington: ['HGC', 'Heliographic Carrington (longitude, latitude in degrees)'],
            }[event.coordinate_system];
            const round = v => (typeof v === 'number' ? Math.round(v * 10) / 10 : (v ?? ''));
            // HEK sends 0,0 (disk centre) for flares it has no location for
            if (Number(event.hv_hpc_x) === 0 && Number(event.hv_hpc_y) === 0) {
                return `<span title="No location from source">—</span>`;
            }
            const text = `\${round(event.hv_hpc_x)}, \${round(event.hv_hpc_y)}`;
            return system ? `<abbr class="position" title="\${system[1]}">\${text} <span class="coord-system">\${system[0]}</span></abbr>` : text;
        }
        // A flare prediction (FP) is about a flare; EVENT_TYPES names its Helioviewer layer instead
        function typeName(event) {
            return event.type === 'FP' ? 'Flare' : (EVENT_TYPES[event.type] || category(event));
        }
        // The label, linked to the event's JSON; predictions drop the "AR 13664 | " prefix
        // Labels are written for HTML (DONKI CMEs carry "&deg;"): decode, then escape as text
        function decodeEntities(text) {
            const area = document.createElement('textarea');
            area.innerHTML = text;
            return area.value;
        }
        function eventCell(event) {
            let label = decodeEntities(event.short_label || event.label || '').trim();
            if (event.is_prediction) {
                label = label.replace(/^[^|]*\|\s*/, '');
            }
            return event.url ? `<a href="\${esc(event.url)}" target="_blank">\${esc(label)}</a>` : esc(label);
        }
        function eventsTable(events, kind) {
            const forecast = kind === 'forecast';
            return `
                <div class="table-wrap"><table class="events-table \${kind}">
                    <thead><tr><th>Source</th>\${forecast ? '<th>Model</th>' : ''}<th>Type</th><th>Event (JSON)</th>\${forecast ? '<th>Issued (UTC)</th>' : ''}<th>Start (UTC)</th><th>End (UTC)</th><th>Position</th></tr></thead>
                    <tbody>\${events.map(e => `
                        <tr data-cat="\${esc(category(e))}">
                            <td class="nowrap">\${esc(sourceName(e))}</td>
                            \${forecast ? `<td class="nowrap">\${esc(category(e))}</td>` : ''}
                            <td class="nowrap">\${esc(typeName(e))}</td>
                            <td>\${eventCell(e)}</td>
                            \${forecast ? `<td class="nowrap">\${hm(e.issue_time)}</td>` : ''}
                            <td class="nowrap">\${hm(e.start)}</td>
                            <td class="nowrap">\${hm(e.end)}</td>
                            <td class="nowrap">\${positionCell(e)}</td>
                        </tr>`).join('')}
                    </tbody>
                </table></div>`;
        }

        // NOAA's forecasts are SWPC's own, not a model's: left out of this page
        const HIDDEN_FORECASTS = ['NOAA'];

        function regionBlock(result) {
            const events = (result.data.events || []).filter(e => !(e.is_prediction && HIDDEN_FORECASTS.includes(category(e))));
            const regionId = (result.data.region || {}).external_id || '';
            const observed = events.filter(e => !e.is_prediction).sort((a, b) => String(a.start).localeCompare(String(b.start)));
            const forecasts = events.filter(e => e.is_prediction)
                .sort((a, b) => String(a.issue_time).localeCompare(String(b.issue_time)) || category(a).localeCompare(category(b)));
            const models = [...new Set(forecasts.map(category))];

            const counts = {};
            events.forEach(e => { counts[category(e)] = (counts[category(e)] ?? 0) + 1; });
            const observedCategories = [...new Set(observed.map(category))];

            const starts = events.map(e => e.start).filter(Boolean).sort();
            const chip = (filter, text, kind = '', active = false) => `<button type="button" class="chip\${kind ? ` chip-\${kind}` : ''}\${active ? ' active' : ''}" data-filter="\${esc(filter)}">\${esc(text)}</button>`;

            let html = `
                <div class="region-block">
                    <h3>\${esc(result.organization)} \${esc(regionId)}</h3>
                    <div class="region-summary">\${events.length} entries: <strong>\${observed.length} observed</strong> · <strong>\${forecasts.length} predictions</strong>\${starts.length ? ` · \${utc(starts[0]).slice(0, 10)} to \${utc(starts[starts.length - 1]).slice(0, 10)}` : ''}</div>
                    <div class="chips">
                        <div class="chip-row">
                            \${chip('all', 'All', '', true)}
                            \${chip('kind:observed', `Observed (\${observed.length})`, 'observed')}
                            \${chip('kind:forecast', `Predicted (\${forecasts.length})`, 'forecast')}
                        </div>
                        <div class="chip-row">
                            \${observedCategories.map(c => chip(`cat:\${c}`, `\${c} (\${counts[c]})`, 'observed')).join('')}
                            \${observedCategories.length && forecasts.length ? '<span class="chip-divider"></span>' : ''}
                            \${models.map(c => chip(`cat:\${c}`, `\${c} (\${counts[c]})`, 'forecast')).join('')}
                        </div>
                    </div>`;

            html += `<div class="kind-section" data-kind="observed"><h4 class="kind-title"><span class="badge badge-observed">Observed</span>Observed events (\${observed.length})</h4>`;
            html += observed.length
                ? eventsTable(observed, 'observed')
                : '<div class="kind-note">No observed events are linked to this region.</div>';
            html += '</div>';

            html += `<div class="kind-section" data-kind="forecast"><h4 class="kind-title"><span class="badge badge-forecast">Prediction</span>Predictions (\${forecasts.length})</h4>`;
            html += forecasts.length
                ? `<div class="kind-note">Flare probabilities issued by forecast models for this region, oldest issue first.</div>\${eventsTable(forecasts, 'forecast')}`
                : '<div class="kind-note">No predictions are linked to this region.</div>';
            html += '</div></div>';

            return html;
        }

        function applyFilter(block, filter) {
            block.querySelectorAll('.chip').forEach(c => c.classList.toggle('active', c.dataset.filter === filter));
            block.querySelectorAll('.kind-section').forEach(section => {
                const kindMatch = filter === 'all' || filter === `kind:\${section.dataset.kind}` || filter.startsWith('cat:');
                let visible = 0;
                section.querySelectorAll('[data-cat]').forEach(el => {
                    const show = kindMatch && (!filter.startsWith('cat:') || filter === `cat:\${el.dataset.cat}`);
                    el.style.display = show ? '' : 'none';
                    visible += show ? 1 : 0;
                });
                section.style.display = kindMatch && (visible > 0 || !filter.startsWith('cat:')) ? '' : 'none';
            });
        }

        function displayResults(results) {
            const resultsDiv = document.getElementById('results');
            resultsDiv.innerHTML = results.map(result => (result.data.events || []).length
                ? regionBlock(result)
                : `<h3>\${esc(result.organization)}</h3><div class="result-item">No entries found for this region</div>`
            ).join('');

            resultsDiv.querySelectorAll('.region-block').forEach(block => {
                block.querySelectorAll('.chip').forEach(c => c.addEventListener('click', () => {
                    applyFilter(block, c.dataset.filter);
                    const query = new URLSearchParams(location.search);
                    const show = showFor(c.dataset.filter);
                    show ? query.set('show', show) : query.delete('show');
                    saveHistory(query);
                }));
                if (pendingShow && block.querySelector(`.chip[data-filter="\${CSS.escape(filterFor(pendingShow))}"]`)) {
                    applyFilter(block, filterFor(pendingShow));
                }
            });
            pendingShow = null;
        }

        // Load region tables on page load
        async function loadRegionTables() {
            const loading = document.getElementById('tablesLoading');
            const content = document.getElementById('tablesContent');

            try {
                const response = await fetch('/api/v1/regions');
                if (!response.ok) throw new Error('Failed to fetch regions');

                const data = await response.json();
                const allRegions = data.regions || [];

                // Filter out MODEL organization and NOAA UNK
                const regions = allRegions.filter(r => {
                    if (r.organization === 'MODEL') return false;
                    if (r.organization === 'NOAA' && r.external_id === 'UNK') return false;
                    return true;
                });

                regionIndex = regions;
                updateSuggestions();

                // Most recent event first
                const latestRegions = [...regions]
                    .sort((a, b) => new Date(b.latest_event_start) - new Date(a.latest_event_start))
                    .slice(0, 10);

                // Sort by event_count descending for top regions
                const topRegions = [...regions]
                    .sort((a, b) => b.event_count - a.event_count)
                    .slice(0, 10);

                // Helper function to format date
                function formatEventDate(dateStr) {
                    return utc(dateStr);
                }

                // The name runs the search on this page; JSON opens the API response
                function regionCell(r) {
                    const query = new URLSearchParams({ organization: r.organization, region: r.external_id });
                    return `<a href="?\${query}" class="region-link" data-org="\${esc(r.organization)}" data-region="\${esc(r.external_id)}" title="Show its observed events and predictions">\${esc(r.organization)} \${esc(r.external_id)}</a>`
                        + ` <a href="/api/v1/regions/\${encodeURIComponent(r.organization)}/\${encodeURIComponent(r.external_id)}" target="_blank" class="json-link">API-JSON</a>`;
                }

                // A count opens the region's search with the matching pill selected
                function countCell(r, show, count) {
                    if (!count) {
                        return `<td>\${count}</td>`;
                    }
                    const query = new URLSearchParams({ organization: r.organization, region: r.external_id, show });
                    return `<td><a href="?\${query}" class="count-link" data-org="\${esc(r.organization)}" data-region="\${esc(r.external_id)}" data-show="\${show}" title="Show its \${show} events">\${count}</a></td>`;
                }

                // Populate latest regions table
                const latestBody = document.getElementById('latestRegionsBody');
                latestBody.innerHTML = latestRegions.map(r => `
                    <tr>
                        <td class="nowrap">\${regionCell(r)}</td>
                        <td class="nowrap">\${formatEventDate(r.latest_event_start)}</td>
                        \${countCell(r, 'observed', r.observed_count)}
                        \${countCell(r, 'predicted', r.prediction_count)}
                    </tr>
                `).join('');

                // Populate top regions table
                const topBody = document.getElementById('topRegionsBody');
                topBody.innerHTML = topRegions.map(r => `
                    <tr>
                        <td class="nowrap">\${regionCell(r)}</td>
                        <td class="nowrap">\${formatEventDate(r.latest_event_start)}</td>
                        \${countCell(r, 'observed', r.observed_count)}
                        \${countCell(r, 'predicted', r.prediction_count)}
                    </tr>
                `).join('');

                loading.style.display = 'none';
                content.style.display = 'block';

            } catch (error) {
                loading.innerHTML = '<div class="error">Error loading regions: ' + error.message + '</div>';
            }
        }

        // Up to 15 regions whose number starts with what is typed, busiest first
        let regionIndex = [];
        function updateSuggestions() {
            const typed = document.getElementById('region_id').value.trim();
            const organization = document.querySelector('input[name="organization"]:checked').value;
            const matches = typed ? regionIndex
                .filter(r => (!organization || r.organization === organization) && String(r.external_id).startsWith(typed))
                .sort((a, b) => b.event_count - a.event_count)
                .slice(0, 15) : [];
            document.getElementById('region_options').innerHTML = matches.map(r =>
                `<option value="\${esc(r.organization)} \${esc(r.external_id)} · \${r.observed_count} observed · \${r.prediction_count} predicted"></option>`
            ).join('');
        }
        // Picking a suggestion searches at once (Chrome sends a plain Event, Firefox insertReplacementText)
        document.getElementById('region_id').addEventListener('input', e => {
            const options = document.getElementById('region_options');
            const picked = !(e instanceof InputEvent) || e.inputType === 'insertReplacementText';
            if (picked && [...options.options].some(o => o.value === e.target.value)) {
                options.innerHTML = '';
                e.target.blur();
                document.getElementById('searchForm').requestSubmit();
                return;
            }
            updateSuggestions();
        });
        document.querySelectorAll('.radio-item').forEach(item => item.addEventListener('click', updateSuggestions));

        function searchRegion(organization, regionId, show = null) {
            pendingShow = show;
            const radio = document.querySelector(`input[name="organization"][value="\${organization || ''}"]`) || document.getElementById('org_all');
            radio.closest('.radio-item').click();
            document.getElementById('region_id').value = regionId;
            document.getElementById('searchForm').requestSubmit();
        }

        document.getElementById('tablesContent').addEventListener('click', e => {
            const link = e.target.closest('.region-link, .count-link');
            if (!link || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) {
                return;
            }
            e.preventDefault();
            searchRegion(link.dataset.org, link.dataset.region, link.dataset.show);
        });

        // Load tables on page load
        loadRegionTables();

        // Shows what the URL asks for without adding a history entry (page load, Back, Forward)
        function restoreFromUrl() {
            const query = new URLSearchParams(location.search);
            const region = query.get('region');
            if (!region) {
                lastSearch = null;
                document.getElementById('org_all').closest('.radio-item').click();
                document.getElementById('region_id').value = '';
                document.getElementById('results').innerHTML = '';
                return;
            }
            const organization = query.get('organization') || '';
            if (lastSearch === `\${organization}|\${region}`) {
                document.querySelectorAll('.region-block').forEach(block => applyFilter(block, filterFor(query.get('show'))));
                return;
            }
            replaceNextHistory = true;
            searchRegion(organization, region, query.get('show'));
        }

        window.addEventListener('popstate', restoreFromUrl);
        restoreFromUrl();
    </script>
</body>
</html>
HTML;

        $response->getBody()->write($html);
        return $response->withHeader('Content-Type', 'text/html');
    }
}
