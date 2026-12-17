<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= esc($title ?? 'Page not found') ?></title>
<style>
    :root {
        color-scheme: light;
        font-family: Arial, Helvetica, sans-serif;
        color: #172033;
        background: #f5f7fb;
    }

    * {
        box-sizing: border-box;
    }

    body {
        min-height: 100vh;
        margin: 0;
        display: grid;
        place-items: center;
        padding: 24px;
        background: radial-gradient(circle at top, #e8efff, #f5f7fb 55%);
    }

    .error-card {
        width: min(100%, 620px);
        padding: clamp(32px, 7vw, 64px);
        text-align: center;
        background: #fff;
        border: 1px solid #e6eaf2;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(23, 32, 51, 0.08);
    }

    .error-code {
        margin: 0;
        color: #2457d6;
        font-size: clamp(5rem, 18vw, 8rem);
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.08em;
    }

    h1 {
        margin: 20px 0 12px;
        font-size: clamp(1.5rem, 5vw, 2rem);
    }

    .error-message {
        margin: 0 auto;
        max-width: 440px;
        color: #5d6678;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .home-link {
        display: inline-block;
        margin-top: 28px;
        padding: 13px 22px;
        color: #fff;
        background: #2457d6;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
    }

    .home-link:hover,
    .home-link:focus-visible {
        background: #1946b5;
    }
</style>
