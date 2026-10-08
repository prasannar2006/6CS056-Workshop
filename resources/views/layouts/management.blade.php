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
    <style>
        :root{--ink:#16231f;--muted:#718078;--line:#e5ebe7;--paper:#f5f7f4;--green:#167a59;--green-dark:#0e6044;--mint:#e8f4ed;--amber:#f4b544;--white:#fff;--red:#bd5147;--shadow:0 12px 35px rgba(27,54,41,.07)}
        *{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}a{color:inherit;text-decoration:none}button,input,select,textarea{font:inherit}.shell{min-height:100vh}.topbar{height:74px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 max(24px,calc((100vw - 1180px)/2));position:sticky;top:0;z-index:5}.brand{display:flex;align-items:center;gap:11px;font:800 18px Manrope,sans-serif;letter-spacing:-.5px}.brand-mark{width:36px;height:36px;border-radius:12px;background:var(--green);color:#fff;display:grid;place-items:center;font-size:18px}.brand small{display:block;color:#8a9690;font:600 10px 'DM Sans',sans-serif;letter-spacing:1.5px;text-transform:uppercase}.nav{display:flex;gap:6px}.nav a{padding:10px 15px;border-radius:9px;color:#65736b;font-weight:600}.nav a:hover,.nav a.active{color:var(--green-dark);background:var(--mint)}.container{max-width:1180px;margin:0 auto;padding:42px 24px 72px}.eyebrow{color:var(--green);font-size:11px;text-transform:uppercase;letter-spacing:1.8px;font-weight:700}.page-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:28px}.page-heading h1{font:800 clamp(30px,4vw,42px) Manrope,sans-serif;letter-spacing:-1.5px;margin:8px 0 7px}.page-heading p{color:var(--muted);margin:0}.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;border:0;border-radius:10px;padding:12px 17px;font-weight:700;cursor:pointer;transition:.18s}.btn-primary{background:var(--green);color:white;box-shadow:0 5px 14px rgba(22,122,89,.18)}.btn-primary:hover{background:var(--green-dark);transform:translateY(-1px)}.btn-light{background:#fff;border:1px solid var(--line);color:#516159}.btn-danger{background:#fff4f2;color:var(--red);border:1px solid #f3dedb}.btn-small{padding:8px 11px;font-size:13px}.panel{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:var(--shadow)}.toolbar{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 20px;border-bottom:1px solid var(--line)}.search{position:relative;flex:1;max-width:440px}.search input{width:100%;padding:11px 14px 11px 40px;border:1px solid var(--line);border-radius:9px;background:#fafcfb;outline:none}.search input:focus,.field input:focus,.field textarea:focus,.field select:focus{border-color:#69a98c;box-shadow:0 0 0 3px #e8f4ed}.search span{position:absolute;left:14px;top:10px;color:#89968e}.result-count{font-size:13px;color:var(--muted)}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:700px}th{text-align:left;padding:13px 20px;color:#849089;background:#fbfcfb;font-size:10px;text-transform:uppercase;letter-spacing:1.1px;font-weight:700}td{padding:16px 20px;border-top:1px solid #edf0ed;vertical-align:middle}tbody tr:hover{background:#fcfdfc}.person{display:flex;align-items:center;gap:12px}.avatar{width:38px;height:38px;border-radius:12px;background:#eaf3ed;color:var(--green);display:grid;place-items:center;font-weight:800}.person-name{font-weight:700}.person-sub{font-size:12px;color:var(--muted);margin-top:3px}.tag{display:inline-flex;align-items:center;padding:5px 9px;border-radius:100px;background:#eef2ef;color:#5e6a63;font-size:11px;font-weight:700}.tag.active{background:#e9f5ed;color:#24734d}.tag.inactive{background:#f1f1ef;color:#788078}.actions{display:flex;align-items:center;gap:7px}.icon-link{color:#718078;font-size:13px;font-weight:600;padding:7px}.icon-link:hover{color:var(--green)}.empty{padding:54px 20px;text-align:center}.empty-icon{font-size:30px}.empty h3{font:700 18px Manrope;margin:12px 0 6px}.empty p{color:var(--muted);margin:0 0 18px}.pagination{padding:15px 20px;border-top:1px solid var(--line)}.pagination nav{display:flex;align-items:center;justify-content:space-between}.pagination nav>div:first-child{color:var(--muted);font-size:13px}.pagination nav span,.pagination nav a{display:inline-block;padding:7px 11px;border:1px solid var(--line);margin-left:4px;border-radius:7px;font-size:13px}.pagination nav span[aria-current]{background:var(--green);color:#fff;border-color:var(--green)}.notice{padding:13px 16px;border-radius:10px;background:#e9f5ed;color:#246344;margin-bottom:20px;font-weight:600}.form-panel{max-width:760px;padding:28px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}.field{display:flex;flex-direction:column;gap:7px}.field.full{grid-column:1/-1}.field label{font-size:13px;font-weight:700}.field label span{color:#9aa49e;font-weight:400}.field input,.field textarea,.field select{width:100%;border:1px solid var(--line);border-radius:9px;padding:12px 13px;background:#fff;outline:none}.field textarea{min-height:110px;resize:vertical}.field .error{color:var(--red);font-size:12px}.form-actions{display:flex;justify-content:space-between;align-items:center;margin-top:26px;padding-top:20px;border-top:1px solid var(--line)}.form-intro{margin:0 0 24px;color:var(--muted)}.detail-head{display:flex;align-items:center;gap:16px;padding:26px;border-bottom:1px solid var(--line)}.detail-head .avatar{width:60px;height:60px;border-radius:18px;font-size:22px}.detail-head h2{font:800 24px Manrope;margin:0 0 5px}.detail-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:0}.detail-item{padding:20px 26px;border-bottom:1px solid #edf0ed}.detail-item label{display:block;color:#859089;font-size:10px;text-transform:uppercase;letter-spacing:1.2px;font-weight:700;margin-bottom:8px}.detail-item p{margin:0;line-height:1.55;white-space:pre-wrap}.detail-actions{padding:20px 26px;display:flex;justify-content:space-between;gap:10px}.filter-select{border:1px solid var(--line);background:white;padding:10px;border-radius:9px;color:#526158}.footer-note{text-align:center;color:#a2aca5;font-size:12px;margin-top:28px}
        .enrollment-section{border-top:1px solid var(--line);padding:23px 26px}.enrollment-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}.enrollment-heading h3{font:700 16px Manrope;margin:0 0 4px}.enrollment-heading p{font-size:13px;color:var(--muted);margin:0}.enrollment-list{border:1px solid var(--line);border-radius:11px;overflow:hidden}.enrollment-row{display:flex;align-items:center;justify-content:space-between;padding:13px 15px;border-bottom:1px solid #edf0ed;gap:14px}.enrollment-row:last-child{border-bottom:0}.enrollment-empty{padding:18px;border:1px dashed var(--line);border-radius:10px;color:var(--muted);font-size:13px}.enroll-form{display:flex;align-items:center;gap:10px;margin-top:15px}.enroll-form label{font-size:13px;font-weight:700;white-space:nowrap}.enroll-form select{min-width:220px;flex:1;border:1px solid var(--line);border-radius:9px;padding:10px;background:white}.device-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}.device-card{padding:22px}.device-card h3{font:700 17px Manrope;margin:12px 0 6px}.device-card p{color:var(--muted);font-size:13px;line-height:1.55;min-height:42px}.device-icon{width:42px;height:42px;border-radius:13px;background:var(--mint);display:grid;place-items:center;font-size:19px;color:var(--green)}.device-output{margin-top:14px;padding:11px;background:#f7f9f7;border-radius:9px;color:#617067;font-size:12px;min-height:40px;line-height:1.5}.camera-preview{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:9px;background:#1c2923;margin-top:12px;display:none}.device-note{color:#728078;font-size:12px;line-height:1.6;margin-top:18px}.device-orientation{height:80px;width:80px;border-radius:50%;background:linear-gradient(145deg,#e8f4ed,#d6e9dc);display:grid;place-items:center;margin:12px auto;color:var(--green);font-size:25px}
        @media(max-width:800px){.device-grid{grid-template-columns:1fr 1fr}}
        @media(max-width:650px){.topbar{height:65px;padding:0 16px}.nav a{padding:9px;font-size:13px}.brand{font-size:16px}.brand-mark{width:32px;height:32px}.container{padding:30px 15px 48px}.page-heading{align-items:flex-start;flex-direction:column}.toolbar{align-items:stretch;flex-direction:column}.search{max-width:none}.form-panel{padding:20px}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}.detail-grid{grid-template-columns:1fr}.result-count{margin-top:2px}.detail-actions{padding:17px;flex-wrap:wrap}.enroll-form{align-items:stretch;flex-direction:column}.enroll-form select{min-width:0}.enrollment-section{padding:19px}.device-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="shell">
    <header class="topbar">
        <a class="brand" href="{{ route('students.index') }}"><span class="brand-mark">N</span><span>Northstar <small>Institute</small></span></a>
        <nav class="nav" aria-label="Main navigation">
            <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">Students</a>
            <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
            <a href="{{ route('devices.index') }}" class="{{ request()->routeIs('devices.*') ? 'active' : '' }}">Device tools</a>
        </nav>
    </header>
    <main class="container">
        @if(session('success'))<div class="notice" role="status">✓ &nbsp;{{ session('success') }}</div>@endif
        @yield('content')
        <div class="footer-note">Northstar Institute · Learning starts with good organization</div>
    </main>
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
</body>
</html>
