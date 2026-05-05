<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Akademik - @yield('title')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .logo h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .logo p {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .user-info {
            text-align: right;
        }
        
        .user-name {
            font-weight: bold;
        }
        
        /* Sidebar */
        .container {
            display: flex;
            min-height: calc(100vh - 120px);
        }
        
        .sidebar {
            width: 260px;
            background-color: #2c3e50;
            color: white;
            padding: 20px 0;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }
        
        .sidebar-menu a:hover {
            background-color: #34495e;
            padding-left: 30px;
        }
        
        .sidebar-menu .active {
            background-color: #3498db;
        }
        
        .sidebar-menu .menu-header {
            padding: 12px 20px;
            font-weight: bold;
            color: #f39c12;
            border-bottom: 1px solid #34495e;
            margin-bottom: 10px;
        }
        
        /* Content */
        .content {
            flex: 1;
            padding: 20px;
        }
        
        .page-header {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ddd;
        }
        
        .page-header h2 {
            color: #2c3e50;
        }
        
        /* Table Styles */
        .data-table {
            width: 100%;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .data-table th {
            background-color: #3498db;
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        .data-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
        }
        
        .data-table tr:hover {
            background-color: #f5f5f5;
        }
        
        /* Footer */
        .footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 14px;
        }
        
        /* Badge */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-active {
            background-color: #27ae60;
            color: white;
        }
        
        .badge-inactive {
            background-color: #e74c3c;
            color: white;
        }
        
        .grade-A { background-color: #27ae60; color: white; padding: 4px 8px; border-radius: 4px; }
        .grade-B { background-color: #3498db; color: white; padding: 4px 8px; border-radius: 4px; }
        .grade-C { background-color: #f39c12; color: white; padding: 4px 8px; border-radius: 4px; }
        .grade-D { background-color: #e67e22; color: white; padding: 4px 8px; border-radius: 4px; }
        .grade-E { background-color: #e74c3c; color: white; padding: 4px 8px; border-radius: 4px; }
        
        .empty-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        /* Card Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #3498db;
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="header">
        <div class="logo">
            <h1>📚 SIAKAD</h1>
            <p>Sistem Informasi Akademik - Rizky Utami</p>
        </div>
        <div class="user-info">
            <div class="user-name">Rizky Utami</div>
            <div style="font-size: 12px;">Teknik Informatika</div>
        </div>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <ul class="sidebar-menu">
                <li class="menu-header">📋 MENU UTAMA</li>
                <li><a href="{{ url('/dashboard_rizky') }}">🏠 Dashboard</a></li>
                
                <li class="menu-header" style="margin-top: 15px;">📚 DATA MASTER</li>
                <li><a href="{{ url('/kurikulum_rizky') }}">📖 Data Kurikulum</a></li>
                <li><a href="{{ url('/kelas_rizky') }}">🏫 Data Kelas</a></li>
                <li><a href="{{ url('/jadwal_rizky') }}">📅 Data Jadwal</a></li>
                <li><a href="{{ url('/nilai_rizky') }}">⭐ Data Nilai</a></li>
            </ul>
        </div>
        
        <div class="content">
            @yield('content')
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; 2026 Sistem Informasi Akademik | Dibuat oleh Rizky Utami | UTS Pemrograman Framework</p>
    </div>
    
    @yield('scripts')
</body>
</html>