@extends('website-view.layout.layout')
@section('title', 'Dokumentasi API - ' . $api->judul)
@section('main')
    <style>
        /* =========================================================
               BREADCRUMB & BASE
               ========================================================= */
        .breadcrumbs {
            padding: 14px 0 !important;
            min-height: auto !important;
            background: #ffffff;
            border-bottom: 1px solid #eef2f6;
        }

        .breadcrumbs h2 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--jdac-navy, #071952);
            margin-bottom: 0 !important;
        }

        .breadcrumbs ol {
            font-size: 12.5px;
            margin-bottom: 0 !important;
            flex-wrap: wrap;
        }

        .apid-page-wrapper {
            background:
                radial-gradient(circle at 92% 4%, rgba(26, 66, 169, 0.045) 0%, transparent 38%),
                radial-gradient(circle at 8% 18%, rgba(245, 158, 11, 0.04) 0%, transparent 32%),
                var(--jdac-bg-soft, #f6f8fc);
            padding: 32px 0 72px;
            min-height: 70vh;
        }

        /* =========================================================
               MASTHEAD / HEADER INFORMASI DATASET API
               ========================================================= */
        .apid-masthead {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 22px;
            padding: 30px 32px;
            margin-bottom: 24px;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 12px 32px -18px rgba(7, 25, 82, 0.14);
        }

        .apid-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .apid-masthead::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 240px;
            height: 100%;
            background-image: radial-gradient(rgba(26, 66, 169, 0.08) 1px, transparent 1px);
            background-size: 16px 16px;
            mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.65), transparent);
            -webkit-mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.65), transparent);
            pointer-events: none;
        }

        .apid-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .apid-badge-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        .apid-method-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.5px;
            padding: 4px 12px;
            border-radius: 50px;
            background: #071952;
            color: #fbbf24;
            text-transform: uppercase !important;
        }

        .apid-access-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 50px;
            text-transform: uppercase !important;
        }

        .apid-access-public {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .apid-access-private {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        .apid-format-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 11px;
            border-radius: 50px;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            text-transform: none !important;
        }

        .apid-sektor-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 50px;
            background: #eef4ff;
            color: var(--jdac-blue, #1a42a9);
            text-transform: none !important;
        }

        .apid-sektor-pill::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--jdac-blue, #1a42a9);
        }

        .apid-title {
            font-size: clamp(1.38rem, 2.4vw, 1.9rem);
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 16px;
            text-wrap: balance;
        }

        .apid-meta-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 22px;
            font-size: 13px;
            color: #475569;
            font-variant-numeric: tabular-nums;
        }

        .apid-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .apid-meta-item i {
            color: #d97706;
            font-size: 15px;
        }

        .apid-description {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #eef2f6;
            font-size: 14px;
            line-height: 1.75;
            color: #334155;
        }

        .apid-description p:last-child {
            margin-bottom: 0;
        }

        /* =========================================================
               SECTION CARDS
               ========================================================= */
        .apid-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 24px;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 10px 28px -18px rgba(7, 25, 82, 0.14);
        }

        .apid-card-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .apid-card-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .apid-card-title::before {
            content: "";
            width: 4px;
            height: 18px;
            border-radius: 4px;
            background: var(--jdac-gold, #f59e0b);
            display: inline-block;
        }

        .apid-card-body {
            padding: 24px;
        }

        /* =========================================================
               ENDPOINT & AUTENTIKASI
               ========================================================= */
        .apid-endpoint-bar {
            display: flex;
            align-items: stretch;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            overflow: hidden;
            background: #f8fafc;
        }

        .apid-endpoint-method {
            background: #071952;
            color: #fbbf24;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12.5px;
            font-weight: 800;
            padding: 0 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            letter-spacing: 0.6px;
            flex-shrink: 0;
        }

        .apid-endpoint-input {
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 13px;
            color: #0f172a;
            padding: 12px 14px;
            min-width: 0;
        }

        .apid-endpoint-actions {
            display: flex;
            align-items: stretch;
            gap: 0;
            flex-shrink: 0;
        }

        .btn-apid-primary {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
            text-decoration: none;
            text-transform: none !important;
            transition: opacity 0.18s ease;
        }

        .btn-apid-primary:hover {
            color: #ffffff;
            opacity: 0.92;
        }

        .btn-apid-success {
            background: #16a34a;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
            text-decoration: none;
            text-transform: none !important;
            transition: background-color 0.18s ease;
        }

        .btn-apid-success:hover {
            background: #15803d;
            color: #ffffff;
        }

        .apid-bearer-note {
            margin-top: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 12.5px;
            color: #475569;
            word-break: break-all;
        }

        .apid-info-banner {
            background: #eef4ff;
            border: 1px solid #dbe6ff;
            border-left: 4px solid var(--jdac-blue, #1a42a9);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: var(--jdac-navy, #071952);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .apid-guest-banner {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 14px;
            padding: 16px 20px;
            margin-top: 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .apid-private-banner {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #f59e0b;
            border-radius: 12px;
            padding: 16px 18px;
            font-size: 13.5px;
            color: #78350f;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* =========================================================
               TABS & CODE BLOCKS
               ========================================================= */
        .apid-nav-pills {
            display: flex;
            flex-wrap: nowrap;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }

        .apid-nav-pills::-webkit-scrollbar {
            display: none;
        }

        .apid-nav-pills .nav-link {
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 8px 15px;
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            background: transparent;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-transform: none !important;
            transition: all 0.18s ease;
        }

        .apid-nav-pills .nav-link:hover {
            background: #eef2f6;
            color: var(--jdac-navy, #071952);
        }

        .apid-nav-pills .nav-link.active {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px -4px rgba(26, 66, 169, 0.45);
        }

        .code-shell {
            background: #0b1220;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #1e293b;
        }

        .code-shell-header {
            background: #111b2e;
            border-bottom: 1px solid #1e293b;
            padding: 9px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .code-lang-label {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11.5px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .code-dots {
            display: inline-flex;
            gap: 5px;
        }

        .code-dots span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .code-copy-btn {
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px;
            padding: 4px 10px;
            font-size: 11.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            text-transform: none !important;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .code-copy-btn:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
        }

        .code-shell pre {
            margin: 0;
            padding: 18px 20px;
            color: #e2e8f0;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 13px;
            line-height: 1.65;
            overflow-x: auto;
        }

        .code-shell pre.json-pre {
            color: #7dd3fc;
            max-height: 480px;
            overflow: auto;
        }

        /* =========================================================
               TABEL STRUKTUR FIELD
               ========================================================= */
        .schema-table-wrap {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow-x: auto;
        }

        .schema-table {
            margin: 0;
            width: 100%;
        }

        .schema-table thead {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
        }

        .schema-table thead th {
            background: transparent !important;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            padding: 12px 16px;
            border: none;
            white-space: nowrap;
        }

        .schema-table tbody td {
            padding: 11px 16px;
            font-size: 13px;
            color: #1e293b;
            border-color: #eef2f6;
            vertical-align: middle;
        }

        .schema-table tbody tr:hover td {
            background: #eef4ff;
        }

        /* =========================================================
               RESPONSIVE MOBILE
               ========================================================= */
        @media (max-width: 767.98px) {
            .apid-page-wrapper {
                padding: 20px 0 48px;
            }

            .apid-masthead {
                padding: 22px 18px;
                border-radius: 18px;
            }

            .apid-masthead::after {
                display: none;
            }

            .apid-card-header {
                padding: 14px 16px;
            }

            .apid-card-body {
                padding: 18px 16px;
            }

            .apid-endpoint-bar {
                flex-direction: column;
            }

            .apid-endpoint-method {
                padding: 8px 14px;
                justify-content: flex-start;
            }

            .apid-endpoint-actions {
                width: 100%;
                border-top: 1px solid #cbd5e1;
            }

            .apid-endpoint-actions>* {
                flex: 1;
            }

            .apid-guest-banner {
                flex-direction: column;
                align-items: flex-start;
            }

            .apid-guest-banner a {
                width: 100%;
            }
        }
    </style>

    @php
        $displayToken = $currentUser && $canAccessApi ? $userToken : 'API_TOKEN_OPD_ANDA';
        $opdLabel = $opd->nama_opd ?? ($dataset->nama_opd ?? '-');
        $updatedLabel = $api->updated_at ? $api->updated_at->format('d M Y') : '-';

        $curlCode = "curl -X GET \"{$api->endpoint_url}\" \\\n  -H \"Accept: application/json\" \\\n  -H \"Authorization: Bearer {$displayToken}\"";
        $phpCode = "\$response = \\Illuminate\\Support\\Facades\\Http::withToken('{$displayToken}')\n    ->acceptJson()\n    ->get('{$api->endpoint_url}');\n\n\$result = \$response->json();\n\$rows   = \$result['data'] ?? [];";
        $jsCode = "fetch('{$api->endpoint_url}', {\n  method: 'GET',\n  headers: {\n    'Accept': 'application/json',\n    'Authorization': 'Bearer {$displayToken}'\n  }\n})\n  .then(res => res.json())\n  .then(json => console.log(json.data));";
        $pythonCode = "import requests\n\nurl = \"{$api->endpoint_url}\"\nheaders = {\n    \"Accept\": \"application/json\",\n    \"Authorization\": \"Bearer {$displayToken}\"\n}\n\nresponse = requests.get(url, headers=headers)\ndata = response.json().get(\"data\", [])";
        $jsonPreview = json_encode($samplePayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2>Dokumentasi REST API</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('web-datasets-api.index') }}">Statistik API Sektoral</a></li>
                        <li>Detail API</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="apid-page-wrapper">
            <div class="container">
                {{-- 1. Masthead Informasi Dataset API --}}
                <div class="apid-masthead">
                    <div class="apid-masthead-inner">
                        <div class="apid-badge-row">
                            <span class="apid-method-pill">
                                <i class="bi bi-code-slash"></i> GET
                            </span>

                            @if ($api->sifat_datasets === 'PUBLIK')
                                <span class="apid-access-pill apid-access-public">
                                    <i class="bi bi-globe2"></i> PUBLIK
                                </span>
                            @else
                                <span class="apid-access-pill apid-access-private">
                                    <i class="bi bi-lock-fill"></i> PRIVATE
                                </span>
                            @endif

                            <span class="apid-format-pill">application/json</span>

                            @if ($api->sektor)
                                <span class="apid-sektor-pill">{{ $api->sektor->nama_sektor }}</span>
                            @endif
                        </div>

                        <h1 class="apid-title">{{ $api->judul }}</h1>

                        <div class="apid-meta-grid">
                            <span class="apid-meta-item">
                                <i class="bi bi-buildings"></i>
                                <span><strong>Produsen Data:</strong> {{ $opdLabel }}</span>
                            </span>
                            <span class="apid-meta-item">
                                <i class="bi bi-calendar3"></i>
                                <span><strong>Tahun:</strong> {{ $dataset->tahun_datasets ?? '-' }}</span>
                            </span>
                            <span class="apid-meta-item">
                                <i class="bi bi-table"></i>
                                <span><strong>Total Baris:</strong> {{ number_format($totalRows) }} data</span>
                            </span>
                            <span class="apid-meta-item">
                                <i class="bi bi-clock-history"></i>
                                <span><strong>Diperbarui:</strong> {{ $updatedLabel }}</span>
                            </span>
                        </div>

                        @if (!empty($dataset->deskripsi))
                            <div class="apid-description">
                                {!! $dataset->deskripsi !!}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- 2. Kotak Endpoint & Autentikasi OPD --}}
                <div class="apid-card">
                    <div class="apid-card-header">
                        <h2 class="apid-card-title">Endpoint & Autentikasi Akses</h2>
                    </div>
                    <div class="apid-card-body">
                        @auth
                            @if ($canAccessApi)
                                <div class="apid-info-banner">
                                    <i class="bi bi-check-circle-fill text-primary fs-5"></i>
                                    <div>
                                        Login terdeteksi sebagai <strong>{{ $currentUser->name }}</strong>. Gunakan URL Endpoint
                                        bertoken di bawah ini untuk integrasi aplikasi OPD Anda.
                                    </div>
                                </div>

                                <label for="endpoint-url-input" class="form-label fw-bold small text-uppercase text-muted mb-2">
                                    URL Endpoint REST API (Sudah Termasuk API Token)
                                </label>
                                <div class="apid-endpoint-bar">
                                    <span class="apid-endpoint-method">GET</span>
                                    <input type="text" id="endpoint-url-input" class="form-control apid-endpoint-input"
                                        value="{{ $endpointWithAuth }}" readonly>
                                    <div class="apid-endpoint-actions">
                                        <button type="button" class="btn-apid-primary"
                                            onclick="copyFromInput('endpoint-url-input', this)">
                                            <i class="bi bi-clipboard"></i><span>Salin URL</span>
                                        </button>
                                        <a href="{{ $endpointWithAuth }}" target="_blank" rel="noopener noreferrer"
                                            class="btn-apid-success">
                                            <i class="bi bi-box-arrow-up-right"></i><span>Buka JSON</span>
                                        </a>
                                    </div>
                                </div>

                                <div class="apid-bearer-note">
                                    <strong class="text-dark">Opsi Header Bearer:</strong> URL dasar
                                    <code>{{ $api->endpoint_url }}</code> juga dapat dipanggil dengan header
                                    <code>Authorization: Bearer {{ $userToken }}</code>
                                </div>
                            @else
                                <div class="apid-private-banner">
                                    <i class="bi bi-lock-fill fs-4 text-warning"></i>
                                    <div>
                                        <strong>Akses Terbatas (PRIVATE):</strong> Dataset API ini bersifat
                                        <strong>PRIVATE</strong>
                                        dan hanya dapat ditarik oleh akun
                                        <strong>{{ $opd->nama_opd ?? 'OPD Pemilik Data' }}</strong>.
                                    </div>
                                </div>
                            @endif
                        @else
                            <label for="endpoint-base-input" class="form-label fw-bold small text-uppercase text-muted mb-2">
                                URL Endpoint Dasar
                            </label>
                            <div class="apid-endpoint-bar">
                                <span class="apid-endpoint-method">GET</span>
                                <input type="text" id="endpoint-base-input" class="form-control apid-endpoint-input"
                                    value="{{ $api->endpoint_url }}" readonly>
                                <div class="apid-endpoint-actions">
                                    <button type="button" class="btn-apid-primary"
                                        onclick="copyFromInput('endpoint-base-input', this)">
                                        <i class="bi bi-clipboard"></i><span>Salin</span>
                                    </button>
                                </div>
                            </div>

                            <div class="apid-guest-banner">
                                <div class="small text-secondary d-flex align-items-center gap-2">
                                    <i class="bi bi-shield-lock-fill text-primary fs-5"></i>
                                    <span>
                                        Layanan <strong>REST API JSON</strong> mewajibkan autentikasi akun <strong>OPD
                                            terdaftar</strong> untuk memperoleh <code>API Token</code>.
                                    </span>
                                </div>
                                <a href="{{ route('login') }}" class="btn-apid-primary rounded-pill px-4">
                                    <i class="bi bi-box-arrow-in-right"></i> Login Akun OPD
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>

                {{-- 3. Contoh Kode Integrasi --}}
                <div class="apid-card">
                    <div class="apid-card-header">
                        <h2 class="apid-card-title">Contoh Integrasi Kode</h2>
                        <ul class="nav nav-pills apid-nav-pills" id="codeTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-curl"
                                    type="button" role="tab">
                                    cURL
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-php" type="button"
                                    role="tab">
                                    PHP / Laravel
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-js" type="button"
                                    role="tab">
                                    JavaScript
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-python"
                                    type="button" role="tab">
                                    Python
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="apid-card-body">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="tab-curl" role="tabpanel">
                                <div class="code-shell">
                                    <div class="code-shell-header">
                                        <span class="code-lang-label">
                                            <span class="code-dots">
                                                <span style="background:#ef4444;"></span>
                                                <span style="background:#f59e0b;"></span>
                                                <span style="background:#22c55e;"></span>
                                            </span>
                                            bash / cURL
                                        </span>
                                        <button type="button" class="code-copy-btn"
                                            onclick="copyFromElement('code-curl', this)">
                                            <i class="bi bi-clipboard"></i><span>Salin Kode</span>
                                        </button>
                                    </div>
                                    <pre><code id="code-curl">{{ $curlCode }}</code></pre>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tab-php" role="tabpanel">
                                <div class="code-shell">
                                    <div class="code-shell-header">
                                        <span class="code-lang-label">
                                            <span class="code-dots">
                                                <span style="background:#ef4444;"></span>
                                                <span style="background:#f59e0b;"></span>
                                                <span style="background:#22c55e;"></span>
                                            </span>
                                            PHP / Laravel
                                        </span>
                                        <button type="button" class="code-copy-btn"
                                            onclick="copyFromElement('code-php', this)">
                                            <i class="bi bi-clipboard"></i><span>Salin Kode</span>
                                        </button>
                                    </div>
                                    <pre><code id="code-php">{{ $phpCode }}</code></pre>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tab-js" role="tabpanel">
                                <div class="code-shell">
                                    <div class="code-shell-header">
                                        <span class="code-lang-label">
                                            <span class="code-dots">
                                                <span style="background:#ef4444;"></span>
                                                <span style="background:#f59e0b;"></span>
                                                <span style="background:#22c55e;"></span>
                                            </span>
                                            JavaScript (Fetch)
                                        </span>
                                        <button type="button" class="code-copy-btn"
                                            onclick="copyFromElement('code-js', this)">
                                            <i class="bi bi-clipboard"></i><span>Salin Kode</span>
                                        </button>
                                    </div>
                                    <pre><code id="code-js">{{ $jsCode }}</code></pre>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tab-python" role="tabpanel">
                                <div class="code-shell">
                                    <div class="code-shell-header">
                                        <span class="code-lang-label">
                                            <span class="code-dots">
                                                <span style="background:#ef4444;"></span>
                                                <span style="background:#f59e0b;"></span>
                                                <span style="background:#22c55e;"></span>
                                            </span>
                                            Python (requests)
                                        </span>
                                        <button type="button" class="code-copy-btn"
                                            onclick="copyFromElement('code-python', this)">
                                            <i class="bi bi-clipboard"></i><span>Salin Kode</span>
                                        </button>
                                    </div>
                                    <pre><code id="code-python">{{ $pythonCode }}</code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 4. Preview Respons JSON & Struktur Kolom Data --}}
                <div class="apid-card mb-0">
                    <div class="apid-card-header">
                        <ul class="nav nav-pills apid-nav-pills" id="previewTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-json-preview"
                                    type="button" role="tab">
                                    <i class="bi bi-braces"></i> Preview Respons JSON
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-schema"
                                    type="button" role="tab">
                                    <i class="bi bi-list-ul"></i> Struktur Field Data ({{ count($columns) }} kolom)
                                </button>
                            </li>
                        </ul>

                        @if ($currentUser && $canAccessApi)
                            <button type="button" class="btn-apid-success rounded-pill px-3 py-2" id="btn-live-test"
                                onclick="runLiveApiTest()">
                                <i class="bi bi-play-fill"></i><span>Jalankan Live Test API</span>
                            </button>
                        @endif
                    </div>

                    <div class="apid-card-body">
                        <div class="tab-content">
                            {{-- Tab Preview JSON --}}
                            <div class="tab-pane fade show active" id="tab-json-preview" role="tabpanel">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <small class="text-muted" id="json-preview-label">
                                        Menampilkan sampel 5 baris pertama dari total {{ number_format($totalRows) }} baris
                                        data:
                                    </small>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-success rounded-pill px-3 py-1" id="json-status-badge">200
                                            OK</span>
                                    </div>
                                </div>

                                <div class="code-shell">
                                    <div class="code-shell-header">
                                        <span class="code-lang-label">
                                            <span class="code-dots">
                                                <span style="background:#ef4444;"></span>
                                                <span style="background:#f59e0b;"></span>
                                                <span style="background:#22c55e;"></span>
                                            </span>
                                            JSON Response
                                        </span>
                                        <button type="button" class="code-copy-btn"
                                            onclick="copyFromElement('json-output', this)">
                                            <i class="bi bi-clipboard"></i><span>Salin JSON</span>
                                        </button>
                                    </div>
                                    <pre class="json-pre"><code id="json-output">{{ $jsonPreview }}</code></pre>
                                </div>
                            </div>

                            {{-- Tab Struktur Field --}}
                            <div class="tab-pane fade" id="tab-schema" role="tabpanel">
                                <div class="schema-table-wrap">
                                    <table class="table table-striped table-hover schema-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 64px;">No</th>
                                                <th>Nama Key / Field JSON</th>
                                                <th>Tipe</th>
                                                <th>Lokasi di Respons</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($columns as $col)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td><code class="fw-semibold">{{ $col }}</code></td>
                                                    <td>
                                                        <span
                                                            class="badge bg-light text-dark border rounded-pill px-2 py-1">
                                                            string / number
                                                        </span>
                                                    </td>
                                                    <td><code>data[].{{ $col }}</code></td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-4">
                                                        Struktur kolom tabel belum tersedia.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main><!-- End #main -->

    <script>
        function writeToClipboard(text, btn, tempLabel) {
            const span = btn ? btn.querySelector('span') : null;
            const icon = btn ? btn.querySelector('i') : null;
            const prevLabel = span ? span.textContent : '';
            const prevIcon = icon ? icon.className : '';

            const showDone = () => {
                if (span) span.textContent = tempLabel || 'Tersalin!';
                if (icon) icon.className = 'bi bi-check2';
                setTimeout(() => {
                    if (span) span.textContent = prevLabel;
                    if (icon) icon.className = prevIcon;
                }, 1800);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(showDone).catch(() => fallbackCopy(text, showDone));
            } else {
                fallbackCopy(text, showDone);
            }
        }

        function fallbackCopy(text, onDone) {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            try {
                document.execCommand('copy');
                onDone();
            } catch (err) {}
            document.body.removeChild(ta);
        }

        function copyFromInput(inputId, btn) {
            const el = document.getElementById(inputId);
            if (!el) return;
            writeToClipboard(el.value, btn, 'Tersalin!');
        }

        function copyFromElement(elementId, btn) {
            const el = document.getElementById(elementId);
            if (!el) return;
            writeToClipboard(el.textContent, btn, 'Tersalin!');
        }

        @if ($currentUser && $canAccessApi)
            function runLiveApiTest() {
                const btn = document.getElementById('btn-live-test');
                const output = document.getElementById('json-output');
                const label = document.getElementById('json-preview-label');
                const badge = document.getElementById('json-status-badge');

                btn.disabled = true;
                btn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span><span>Mengambil data...</span>';

                fetch(@json($api->endpoint_url), {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + @json($userToken)
                        }
                    })
                    .then(async response => {
                        badge.textContent = response.status + ' ' + response.statusText;
                        badge.className = response.ok ?
                            'badge bg-success rounded-pill px-3 py-1' :
                            'badge bg-danger rounded-pill px-3 py-1';
                        const data = await response.json();
                        output.textContent = JSON.stringify(data, null, 2);
                        label.textContent = 'Hasil Live Request langsung dari endpoint API (' + new Date()
                            .toLocaleTimeString('id-ID') + '):';
                    })
                    .catch(err => {
                        badge.textContent = 'Error';
                        badge.className = 'badge bg-danger rounded-pill px-3 py-1';
                        output.textContent = JSON.stringify({
                            error: err.message
                        }, null, 2);
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-play-fill"></i><span>Jalankan Live Test API</span>';
                    });
            }
        @endif
    </script>
@endsection
