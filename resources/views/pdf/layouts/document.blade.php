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

        /* Utility adjustments for PDFs */
        .uppercase {
            text-transform: uppercase;
        }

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

        .gap-6 {
            gap: 1rem;
        }

        .grid-cols-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .inline-table {
            width: 100%;
            border-spacing: 1rem 0;
        }

        .signature-container {
            text-align: right;
        }

        .signature-container img {
            max-height: 120px;
        }

        body {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        footer {
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            background-color: #f1f5f9;
            color: #525252;
            text-align: center;
            font-size: 0.75rem;
            padding: 0.75rem 0;
        }

        @page {
            margin: 36px;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="py-4">
        @yield('content')
    </div>
    @stack('scripts')
</body>

</html>
