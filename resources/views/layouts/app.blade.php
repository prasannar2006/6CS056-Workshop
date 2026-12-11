<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Northstar Institute') · Northstar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
<div class="shell">
    @include('partials.navbar')
    <main class="container">
        <x-alert />
        @yield('content')
    </main>
    @include('partials.footer')
</div>
<script>
(() => {
    let orientationHandler = null;
    const stopCamera = () => {
        if (window.trainingCamera) {
            window.trainingCamera.getTracks().forEach((track) => track.stop());
            window.trainingCamera = null;
        }
        if (orientationHandler) {
            window.removeEventListener('deviceorientation', orientationHandler);
            orientationHandler = null;
        }
    };
    const renderPage = async (url, method = 'GET', body = undefined, push = true) => {
        const response = await fetch(url, { method, body, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }, credentials: 'same-origin' });
        if (response.redirected && new URL(response.url).pathname.startsWith('/login')) {
            location.assign(response.url);
            return;
        }
        const html = await response.text();
        const next = new DOMParser().parseFromString(html, 'text/html');
        stopCamera();
        document.title = next.title;
        document.body.innerHTML = next.body.innerHTML;
        window.dispatchEvent(new Event('workshop:page-rendered'));
        if (push) history.pushState({}, '', response.url);
        window.scrollTo(0, 0);
    };
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || link.target || link.hasAttribute('download')) return;
        const url = new URL(link.href, location.href);
        if (url.origin !== location.origin || url.pathname.startsWith('/logout')) return;
        if (url.pathname.startsWith('/storage/')) return;
        event.preventDefault();
        renderPage(url.href).catch(() => location.assign(url.href));
    });
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || form.target || form.enctype === 'multipart/form-data') return;
        event.preventDefault();
        const method = (form.querySelector('[name="_method"]')?.value || form.method || 'GET').toUpperCase();
        const url = new URL(form.action, location.href);
        let body;
        if (method === 'GET') {
            new FormData(form).forEach((value, key) => url.searchParams.set(key, String(value)));
        } else {
            body = new FormData(form);
        }
        renderPage(url.href, method === 'GET' ? 'GET' : 'POST', body).catch(() => form.submit());
    });
    window.addEventListener('popstate', () => renderPage(location.href, 'GET', undefined, false).catch(() => location.reload()));
    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-device-action]');
        if (!button) return;
        const output = document.getElementById(button.dataset.output);
        if (!output) return;
        const action = button.dataset.deviceAction;
        try {
            if (action === 'location') {
                if (!navigator.geolocation) throw new Error('Geolocation is not available in this browser.');
                output.textContent = 'Waiting for location permission…';
                navigator.geolocation.getCurrentPosition(({ coords }) => {
                    output.textContent = `Latitude ${coords.latitude.toFixed(5)}, longitude ${coords.longitude.toFixed(5)} · accuracy ${Math.round(coords.accuracy)} m`;
                }, (error) => { output.textContent = error.message; }, { enableHighAccuracy: true, timeout: 10000 });
            }
            if (action === 'camera') {
                if (!navigator.mediaDevices?.getUserMedia) throw new Error('Camera access requires a supported browser on HTTPS or localhost.');
                stopCamera();
                window.trainingCamera = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                const video = document.getElementById('camera-preview');
                video.srcObject = window.trainingCamera;
                video.style.display = 'block';
                await video.play();
                output.textContent = 'Camera is on. The video stays in this browser and is not uploaded.';
                button.textContent = 'Stop camera';
                button.dataset.deviceAction = 'camera-stop';
            }
            if (action === 'camera-stop') {
                stopCamera();
                const video = document.getElementById('camera-preview');
                video.srcObject = null;
                video.style.display = 'none';
                output.textContent = 'Camera stopped.';
                button.textContent = 'Start camera';
                button.dataset.deviceAction = 'camera';
            }
            if (action === 'orientation') {
                if (orientationHandler) window.removeEventListener('deviceorientation', orientationHandler);
                orientationHandler = (sensorEvent) => {
                    output.textContent = `Tilt left/right: ${Math.round(sensorEvent.gamma || 0)}° · forward/back: ${Math.round(sensorEvent.beta || 0)}°`;
                    const dot = document.getElementById('orientation-dot');
                    if (dot) dot.style.transform = `rotate(${Math.round(sensorEvent.gamma || 0)}deg)`;
                };
                if (!('DeviceOrientationEvent' in window)) throw new Error('Device orientation is not available on this device.');
                if (typeof DeviceOrientationEvent.requestPermission === 'function' && await DeviceOrientationEvent.requestPermission() !== 'granted') throw new Error('Permission was not granted.');
                window.addEventListener('deviceorientation', orientationHandler, { once: false });
                output.textContent = 'Move your device to view its orientation.';
            }
        } catch (error) {
            output.textContent = error.message || 'Unable to access this device feature.';
        }
    });
    window.addEventListener('pagehide', stopCamera);
})();
</script>
<script src="{{ asset('js/workshop5.js') }}" defer></script>
</body>
</html>
