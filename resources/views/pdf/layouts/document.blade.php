<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Document')</title>
    @php
        $templateCssPath = resource_path('views/pdf/templid-free-html-invoice-design-template/style.css');
        $templateCss = file_exists($templateCssPath) ? file_get_contents($templateCssPath) : '';
    @endphp
    <style>
        {!! $templateCss !!}

        .uppercase { text-transform: uppercase; }

        .card {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1rem;
        }

        .card-sm {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 0.75rem;
        }

        .inline-table {
            width: 100%;
            border-spacing: 1rem 0;
        }

        .signature-container { text-align: right; }
        .signature-container img { max-height: 120px; }

        body {
            margin: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .content-wrapper {
            padding: 0 24px 120px;
        }

        footer {
            position: fixed;
            left: 0;
            bottom: 0;
            width: calc(100% + 72px);
            margin-left: -36px;
            background: linear-gradient(120deg, #ea580c, #fb923c);
            color: #fff;
            text-align: center;
            font-size: 0.85rem;
            padding: 0.65rem 1rem;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.08);
        }

        .footer-content {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1.2rem;
            flex-wrap: wrap;
        }

        .footer-item {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-weight: 600;
        }

        .footer-icon svg {
            width: 0.9rem;
            height: 0.9rem;
            fill: currentColor;
        }

        @page {
            margin: 36px 36px 120px 36px;
        }
    </style>
    @stack('styles')
</head>

<body>
    @php
        $appName = config('app.name', env('APP_NAME'));
        $appEmail = env('APP_EMAIL');
        $appPhone = env('APP_PHONE');
        $appAddress = env('APP_ADDRESS');
    @endphp
    <div class="content-wrapper">
        @yield('content')
    </div>
    <footer>
        <div class="footer-content">
            @if($appName)
                <span class="footer-item">
                    <span class="footer-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 3h16a1 1 0 0 1 1 1v16h-6v-6H9v6H3V4a1 1 0 0 1 1-1zm6 5v3h4V8h-4zm-4 9h2v-4H6v4z"/></svg>
                    </span>
                    {{ $appName }}
                </span>
            @endif
            @if($appEmail)
                <span class="footer-item">
                    <span class="footer-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm0 2v.35l8 5.3 8-5.3V7H4zm16 10V9.65l-7.4 4.9a1 1 0 0 1-1.2 0L4 9.65V17h16z"/></svg>
                    </span>
                    {{ $appEmail }}
                </span>
            @endif
            @if($appPhone)
                <span class="footer-item">
                    <span class="footer-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.62 3.16a1 1 0 0 1 1.11-.27l3.54 1.42a1 1 0 0 1 .63.92v2.77a1 1 0 0 1-.29.71l-1.71 1.71a13.05 13.05 0 0 0 5.66 5.66l1.71-1.71a1 1 0 0 1 .71-.29h2.77a1 1 0 0 1 .92.63l1.42 3.54a1 1 0 0 1-.27 1.11 5 5 0 0 1-3.54 1.32C9.27 21.99 2 14.72 2 6.7a5 5 0 0 1 1.32-3.54z"/></svg>
                    </span>
                    {{ $appPhone }}
                </span>
            @endif
            @if($appAddress)
                <span class="footer-item">
                    <span class="footer-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 1 7 7c0 4.07-3.45 8.39-6.11 10.84a1.5 1.5 0 0 1-1.78 0C8.45 17.39 5 13.07 5 9a7 7 0 0 1 7-7zm0 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8z"/></svg>
                    </span>
                    {{ $appAddress }}
                </span>
            @endif
        </div>
    </footer>
    @stack('scripts')
</body>

</html>
