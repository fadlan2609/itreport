<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Logo Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/photo1.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/photo1.png') }}">
    
    <title>Laporan IT - PT. BPRS AMANAH BANGSA</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/file-saver@2.0.5/dist/FileSaver.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/docx@8.5.0/build/index.min.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1e3c72;
            --primary-dark: #0f2b4f;
            --primary-light: #2a5298;
            --secondary: #667eea;
            --accent: #f4a261;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --dark: #343a40;
            --white: #ffffff;
            --shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 8px 25px rgba(0, 0, 0, 0.1);
            --radius: 12px;
            --radius-sm: 8px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: var(--radius);
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
            box-shadow: var(--shadow-lg);
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            background: white;
            border-radius: 12px;
            padding: 8px;
        }

        .logo-info h2 {
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .logo-info p {
            color: rgba(255,255,255,0.85);
            font-size: 0.7rem;
        }

        .header-title {
            text-align: right;
        }

        .header-title h1 {
            color: white;
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .stats {
            display: flex;
            gap: 15px;
        }

        .stat {
            background: rgba(255,255,255,0.15);
            padding: 6px 15px;
            border-radius: 30px;
            font-size: 0.8rem;
            color: white;
            font-weight: 500;
        }

        .stat i {
            margin-right: 6px;
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            background: white;
            padding: 6px;
            border-radius: 50px;
            box-shadow: var(--shadow);
        }

        .tab-btn {
            flex: 1;
            padding: 14px 24px;
            background: transparent;
            border: none;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--gray);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .tab-btn i {
            font-size: 1rem;
        }

        .tab-btn:hover {
            background: var(--gray-light);
            color: var(--primary);
        }

        .tab-btn.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            box-shadow: 0 4px 10px rgba(30, 60, 114, 0.3);
        }

        /* Tab Content */
        .tab-content {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Card */
        .card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            padding: 20px 28px;
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .card-header i {
            font-size: 1.5rem;
            color: var(--primary);
        }

        .card-header h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
        }

        .badge {
            margin-left: auto;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 6px 15px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Form */
        form {
            padding: 30px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray);
            margin-bottom: 8px;
        }

        .form-group label i {
            color: var(--primary);
            width: 20px;
            margin-right: 5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 12px 15px;
            border: 1.5px solid var(--gray-light);
            border-radius: var(--radius-sm);
            font-size: 0.85rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
        }

        .form-group input[readonly] {
            background: #f5f5f5;
            color: var(--gray);
            cursor: not-allowed;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--gray-light);
        }

        /* Buttons */
        .btn-primary, .btn-secondary {
            padding: 11px 28px;
            border: none;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 60, 114, 0.3);
        }

        .btn-secondary {
            background: #f8f9fa;
            color: var(--gray);
            border: 1px solid var(--gray-light);
        }

        .btn-secondary:hover {
            background: var(--gray-light);
        }

        /* Filter Bar */
        .filter-bar {
            padding: 18px 25px;
            background: white;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-bar select,
        .filter-bar input {
            padding: 10px 15px;
            border: 1.5px solid var(--gray-light);
            border-radius: var(--radius-sm);
            font-size: 0.85rem;
            min-width: 160px;
            background: white;
        }

        .filter-bar input {
            min-width: 220px;
        }

        .export-group {
            display: flex;
            gap: 10px;
            margin-left: auto;
        }

        .btn-excel, .btn-pdf, .btn-word {
            padding: 8px 18px;
            border: none;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-excel { background: #1F7B4D; color: white; }
        .btn-pdf { background: #D32F2F; color: white; }
        .btn-word { background: #2B579A; color: white; }
        .btn-excel:hover, .btn-pdf:hover, .btn-word:hover {
            transform: translateY(-1px);
            filter: brightness(1.05);
        }

        /* Table */
        .table-wrapper {
            overflow-x: auto;
            padding: 0 25px 25px 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 14px 12px;
            background: #f8f9fa;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--gray);
            border-bottom: 2px solid var(--gray-light);
        }

        td {
            padding: 14px 12px;
            font-size: 0.8rem;
            border-bottom: 1px solid var(--gray-light);
            vertical-align: top;
        }

        tr:hover {
            background: rgba(0, 0, 0, 0.02);
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .status-completed { background: #d4edda; color: #155724; }
        .status-progress { background: #fff3cd; color: #856404; }
        .status-pending { background: #f8d7da; color: #721c24; }

        /* Action Buttons */
        .btn-edit, .btn-delete {
            padding: 5px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.7rem;
            margin: 0 3px;
            transition: all 0.2s ease;
        }

        .btn-edit { background: #FF9800; color: white; }
        .btn-delete { background: var(--danger); color: white; }
        .btn-edit:hover, .btn-delete:hover { opacity: 0.85; transform: scale(1.02); }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(3px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 550px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            animation: modalIn 0.3s ease;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 { color: var(--primary); font-size: 1.1rem; }
        .close { font-size: 26px; cursor: pointer; color: var(--gray); transition: 0.2s; }
        .close:hover { color: var(--danger); }

        .modal-body { padding: 24px; }
        .modal-footer { padding: 16px 24px; border-top: 1px solid var(--gray-light); display: flex; justify-content: flex-end; gap: 12px; }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 2000;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .loading-card {
            background: white;
            padding: 35px 45px;
            border-radius: 20px;
            text-align: center;
            box-shadow: var(--shadow-lg);
        }

        .loading-spinner {
            width: 45px;
            height: 45px;
            border: 3px solid var(--gray-light);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 18px;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--dark);
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 0.85rem;
            z-index: 2100;
            transform: translateX(120%);
            transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: var(--shadow-lg);
        }

        .toast.show { transform: translateX(0); }
        .toast.success { background: var(--success); }
        .toast.error { background: var(--danger); }

        /* Responsive */
        @media (max-width: 768px) {
            body { padding: 12px; }
            .header { flex-direction: column; text-align: center; }
            .header-title { text-align: center; }
            .stats { justify-content: center; }
            .tabs { flex-direction: column; border-radius: var(--radius); }
            .tab-btn { justify-content: center; }
            .filter-bar { flex-direction: column; align-items: stretch; }
            .export-group { margin-left: 0; justify-content: center; }
            form { padding: 20px; }
            .table-wrapper { padding: 0 15px 15px 15px; }
            th, td { font-size: 0.7rem; padding: 10px 8px; }
        }

        @media (max-width: 480px) {
            .form-actions { flex-direction: column; }
            .btn-primary, .btn-secondary { justify-content: center; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
    
    @stack('scripts')
</body>
</html>