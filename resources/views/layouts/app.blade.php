<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }

        body {
            background: #f5f6fa;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #1a1d23;
            font-size: 14px;
        }

        .page-wrapper {
            max-width: 1100px;
            margin: 32px auto;
            padding: 0 16px;
        }

        .card {
            background: #fff;
            border: 1px solid #e8eaed;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f1f3;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .page-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }

        .count-pill {
            display: inline-flex;
            align-items: center;
            background: #eff6ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 500;
            padding: 2px 10px;
            border-radius: 20px;
            margin-left: 8px;
        }

        .btn-add {
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.15s;
        }
        .btn-add:hover { background: #1d4ed8; color: #fff; }

        .card-body { padding: 20px 24px; }

        /* Search */
        .search-wrap {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
        }

        .search-input {
            flex: 1;
            height: 36px;
            border: 1px solid #e2e5ea;
            border-radius: 8px;
            padding: 0 14px;
            font-size: 13px;
            color: #374151;
            outline: none;
            transition: border 0.15s, box-shadow 0.15s;
        }
        .search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        .btn-search {
            height: 36px;
            padding: 0 16px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-search:hover { background: #1d4ed8; }

        .btn-clear {
            height: 36px;
            padding: 0 14px;
            background: #f3f4f6;
            color: #6b7280;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: background 0.15s;
        }
        .btn-clear:hover { background: #e5e7eb; color: #374151; }

        /* Table */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #9ca3af;
            padding: 10px 14px;
            background: #fafafa;
            border-bottom: 1px solid #f0f1f3;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid #f7f8f9;
            transition: background 0.1s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #fafbff; }

        tbody td {
            padding: 12px 14px;
            color: #374151;
            vertical-align: middle;
        }

        .id-badge {
            display: inline-block;
            background: #f3f4f6;
            color: #6b7280;
            font-size: 12px;
            font-weight: 500;
            padding: 2px 8px;
            border-radius: 6px;
            min-width: 28px;
            text-align: center;
        }

        .student-name {
            font-weight: 500;
            color: #111827;
        }

        .student-email {
            color: #6b7280;
            font-size: 13px;
        }

        .age-val, .phone-val {
            color: #6b7280;
            font-size: 13px;
        }

        /* Action buttons */
        .actions {
            display: flex;
            gap: 6px;
            justify-content: flex-end;
        }

        .btn-edit {
            height: 30px;
            padding: 0 12px;
            background: #fff7ed;
            color: #c2410c;
            border: 1px solid #fed7aa;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.15s;
            white-space: nowrap;
        }
        .btn-edit:hover {
            background: #ffedd5;
            border-color: #fb923c;
            color: #9a3412;
        }

        .btn-delete {
            height: 30px;
            padding: 0 12px;
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            transition: all 0.15s;
            white-space: nowrap;
        }
        .btn-delete:hover {
            background: #ffe4e6;
            border-color: #fb7185;
            color: #9f1239;
        }

        /* Alert */
        .alert-success-custom {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Pagination */
        .pagination-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #f0f1f3;
        }

        .pagination-info {
            font-size: 12px;
            color: #9ca3af;
        }

        .pagination-links {
            display: flex;
            gap: 4px;
        }

        .page-btn {
            min-width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 13px;
            color: #374151;
            text-decoration: none;
            transition: all 0.15s;
            background: #fff;
            padding: 0 6px;
        }
        .page-btn:hover { background: #f9fafb; border-color: #d1d5db; color: #111827; }
        .page-btn.active {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
            font-weight: 500;
        }
        .page-btn.disabled {
            opacity: 0.4;
            pointer-events: none;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #9ca3af;
        }
        .empty-state-icon {
            font-size: 36px;
            margin-bottom: 10px;
            opacity: 0.4;
        }
        .empty-state p { font-size: 13px; margin: 0; }
    </style>
</head>
<body>
<div class="page-wrapper">
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>