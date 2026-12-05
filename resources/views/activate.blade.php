<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Activate your license</title>
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #172033; background: #f4f6fb; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 28px 16px; background: radial-gradient(ellipse at 50% 0%, #e6eaff 0, #f4f6fb 55%); }
        .shell { width: min(100%, 456px); }
        .brand { display: flex; justify-content: center; margin-bottom: 22px; }
        .brand-mark { width: 48px; height: 48px; display: grid; place-items: center; border-radius: 15px; color: white; background: linear-gradient(145deg, #6558e8, #4236b7); box-shadow: 0 10px 24px #5145cd40; }
        .brand-mark svg { width: 24px; height: 24px; }
        .card { overflow: hidden; border: 1px solid #e6e9f2; border-radius: 20px; background: white; box-shadow: 0 24px 70px #28325b12; }
        .card-head { padding: 30px 34px 22px; text-align: center; }
        .eyebrow { margin: 0 0 9px; color: #6558d9; font-size: 11px; font-weight: 750; letter-spacing: .13em; text-transform: uppercase; }
        h1 { margin: 0; font-size: 25px; letter-spacing: -.035em; }
        .subhead { max-width: 330px; margin: 10px auto 0; color: #697386; font-size: 14px; line-height: 1.6; }
        .card-body { padding: 0 34px 30px; }
        .domain { display: flex; align-items: center; gap: 11px; margin: 0 0 23px; padding: 13px 14px; border: 1px solid #e9eaf2; border-radius: 12px; background: #f8f9fc; }
        .domain-icon { color: #7165d9; }
        .domain-label { display: block; color: #7d8596; font-size: 11px; font-weight: 650; letter-spacing: .04em; text-transform: uppercase; }
        .domain-value { display: block; overflow: hidden; margin-top: 3px; color: #252c3b; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 13px; text-overflow: ellipsis; white-space: nowrap; }
        label { display: block; margin-bottom: 8px; color: #333b4d; font-size: 13px; font-weight: 650; }
        .input-wrap { position: relative; }
        .key-icon { position: absolute; top: 14px; left: 14px; color: #8991a1; pointer-events: none; }
        input { display: block; width: 100%; height: 48px; padding: 0 14px 0 43px; border: 1px solid #dce0ea; border-radius: 11px; outline: none; background: white; color: #20283a; font: inherit; font-size: 14px; transition: border-color .15s, box-shadow .15s; }
        input:focus { border-color: #7468e3; box-shadow: 0 0 0 4px #7468e31c; }
        input::placeholder { color: #a3a9b6; }
        .error { margin: 9px 0 0; color: #c03948; font-size: 12px; line-height: 1.5; }
        .status { margin: 0 0 16px; padding: 11px 13px; border: 1px solid #bfe8d0; border-radius: 10px; background: #effbf4; color: #247647; font-size: 13px; }
        button { display: flex; width: 100%; height: 48px; align-items: center; justify-content: center; gap: 9px; margin-top: 19px; border: 0; border-radius: 11px; background: linear-gradient(100deg, #5b50d5, #4739b9); box-shadow: 0 7px 16px #5145cd2c; color: white; cursor: pointer; font: inherit; font-size: 14px; font-weight: 700; transition: filter .15s, transform .15s; }
        button:hover { filter: brightness(1.07); transform: translateY(-1px); }
        .footnote { margin: 17px 4px 0; color: #858d9c; font-size: 11px; line-height: 1.6; text-align: center; }
        @media (max-width: 480px) { .card-head { padding: 26px 22px 20px; } .card-body { padding: 0 22px 25px; } h1 { font-size: 23px; } }
    </style>
</head>
<body>
    <main class="shell">
        <div class="brand" aria-hidden="true">
            <div class="brand-mark"><svg viewBox="0 0 24 24" fill="none"><path d="M7.4 10V7.7a4.6 4.6 0 0 1 9.2 0V10M6.5 10h11a1.5 1.5 0 0 1 1.5 1.5v7a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 18.5v-7A1.5 1.5 0 0 1 6.5 10Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M12 14v2.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></div>
        </div>
        <section class="card" aria-labelledby="title">
            <header class="card-head">
                <p class="eyebrow">Secure activation</p>
                <h1 id="title">Activate your license</h1>
                <p class="subhead">Enter the license key provided by your software vendor to finish setting up this application.</p>
            </header>
            <div class="card-body">
                @if (session('status'))
                    <div class="status" role="status">{{ session('status') }}</div>
                @endif
                <div class="domain">
                    <svg class="domain-icon" width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 12h17M12 3c2.3 2.5 3.4 5.5 3.4 9s-1.1 6.5-3.4 9c-2.3-2.5-3.4-5.5-3.4-9S9.7 5.5 12 3Z" stroke="currentColor" stroke-width="1.5"/></svg>
                    <div><span class="domain-label">Activating for this domain</span><span class="domain-value">{{ $domain }}</span></div>
                </div>
                <form method="POST" action="{{ route('license-guard.activate.store') }}">
                    @csrf
                    <label for="license_key">License key</label>
                    <div class="input-wrap">
                        <svg class="key-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="8" cy="15" r="4" stroke="currentColor" stroke-width="1.7"/><path d="m11 12 8-8m-3 3 3 3m-6-1 3 3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <input id="license_key" name="license_key" type="text" value="{{ old('license_key') }}" placeholder="Paste your license key" autocomplete="off" required autofocus>
                    </div>
                    @error('license_key') <p class="error" role="alert">{{ $message }}</p> @enderror
                    <button type="submit"><span>Activate license</span><svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                </form>
                <p class="footnote">Your key is checked with the license server and stored securely on this installation. Need a key? Contact your software provider.</p>
            </div>
        </section>
    </main>
</body>
</html>
