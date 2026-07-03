<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? 'Smart Finance' }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                colors: {
                    primary: { DEFAULT: '#6366F1', dark: '#4F46E5', light: '#EEF2FF' },
                },
            },
        },
    };
</script>
<style>
    html, body { height: 100%; overflow: hidden; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .blob-top { background: radial-gradient(ellipse at center, rgba(99,102,241,.18) 0%, transparent 70%); }
    .blob-bottom { background: radial-gradient(ellipse at center, rgba(139,92,246,.12) 0%, transparent 70%); }
    .cta-gradient { background: linear-gradient(135deg, #6366F1 0%, #7C3AED 50%, #8B5CF6 100%); }
</style>
