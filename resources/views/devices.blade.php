@extends('layouts.management')
@section('title', 'Device tools')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Browser capabilities</div><h1>Device tools</h1><p>Try the features your device and browser make available.</p></div></div>
<div class="device-grid">
    <section class="panel device-card"><div class="device-icon">⌖</div><h3>Location</h3><p>Read your current coordinates after you grant the browser permission.</p><button class="btn btn-primary btn-small" type="button" data-device-action="location" data-output="location-output">Share current location</button><div class="device-output" id="location-output" role="status">Location is only requested when you press the button.</div></section>
    <section class="panel device-card"><div class="device-icon">▣</div><h3>Camera</h3><p>Preview a live camera stream in this page. Video is not recorded or uploaded.</p><button class="btn btn-primary btn-small" type="button" data-device-action="camera" data-output="camera-output">Start camera</button><video class="camera-preview" id="camera-preview" autoplay playsinline muted aria-label="Local camera preview"></video><div class="device-output" id="camera-output" role="status">Camera permission is requested only when you press the button.</div></section>
    <section class="panel device-card"><div class="device-icon">◉</div><h3>Device orientation</h3><p>On a supported phone or tablet, move the device to view its orientation.</p><div class="device-orientation" id="orientation-dot" aria-hidden="true">✦</div><button class="btn btn-primary btn-small" type="button" data-device-action="orientation" data-output="orientation-output">Enable orientation</button><div class="device-output" id="orientation-output" role="status">This capability depends on your device and browser permissions.</div></section>
</div>
<p class="device-note">These tools run in your browser. Location, camera, and motion permissions are controlled by your device. Camera and location need a secure context (HTTPS or localhost); some phones require a direct tap to enable motion sensors.</p>
@endsection
