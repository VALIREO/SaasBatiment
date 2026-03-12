<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Invoice SaaS</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-color: #0b0f19;
            --surface-color: rgba(15, 23, 42, 0.6);
            --text-main: #ffffff;
            --text-muted: #94a3b8;
            --accent-primary: #3b82f6;
            --accent-secondary: #8b5cf6;
            --glass-border: rgba(255, 255, 255, 0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* Ambient background */
        body::before {
            content: ''; position: fixed;
            top: -200px; left: -200px; width: 600px; height: 600px;
            border-radius: 50%; filter: blur(140px); z-index: -1;
            background: rgba(59, 130, 246, 0.15);
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--surface-color);
            border-right: 1px solid var(--glass-border);
            backdrop-filter: blur(24px);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            left: 0; top: 0;
        }

        .logo {
            font-size: 1.5rem; font-weight: 700;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none; display: flex; align-items: center; gap: 0.5rem;
            margin-bottom: 3rem;
        }

        .nav-item {
            padding: 0.8rem 1rem;
            border-radius: 8px;
            color: var(--text-muted);
            text-decoration: none;
            display: flex; align-items: center; gap: 0.75rem;
            transition: all 0.3s;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .nav-item.active, .nav-item:hover {
            background: rgba(59, 130, 246, 0.1);
            color: var(--text-main);
        }

        .nav-item.active { border-left: 3px solid var(--accent-primary); border-radius: 0 8px 8px 0; }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 2rem 3rem;
        }

        header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 2.5rem;
        }

        .user-profile {
            display: flex; align-items: center; gap: 1rem;
        }

        .avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: var(--accent-gradient);
            display: flex; align-items: center; justify-content: center;
            font-weight: 600;
        }

        /* Dashboard Cards */
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem; margin-bottom: 2.5rem;
        }

        .stat-card {
            background: var(--surface-color);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 1.5rem;
            backdrop-filter: blur(12px);
            transition: transform 0.3s;
        }

        .stat-card:hover { transform: translateY(-5px); }

        .stat-title { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem; }
        .stat-value { font-size: 2rem; font-weight: 600; }

        /* Recent Invoices Table */
        .table-container {
            background: var(--surface-color);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            backdrop-filter: blur(12px);
            padding: 1.5rem;
        }

        .table-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 1.5rem;
        }

        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid var(--glass-border); }
        th { color: var(--text-muted); font-weight: 500; font-size: 0.9rem; }
        
        .status { padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.8rem; font-weight: 500; }
        .status.paid { background: rgba(34, 197, 94, 0.1); color: #4ade80; border: 1px solid rgba(34,197,94,0.2); }
        .status.pending { background: rgba(234, 179, 8, 0.1); color: #facc15; border: 1px solid rgba(234,179,8,0.2); }

    </style>
</head>
<body>
    @include('partials.notifications')
    <aside class="sidebar">
        <a href="/" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #3b82f6;">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            InvoiceSaaS
        </a>

        <nav>
            <a href="{{ route('dashboard') }}" class="nav-item active">Dashboard</a>
            <a href="{{ route('clients') }}" class="nav-item">Clients</a>
            <a href="{{ route('invoices') }}" class="nav-item">Invoices</a>
            <a href="{{ route('payments') }}" class="nav-item">Payments</a>
            <a href="{{ route('products') }}" class="nav-item">Products</a>
            <a href="{{ route('quotes') }}" class="nav-item">Quotes</a>
            <a href="{{ route('taxes') }}" class="nav-item">Taxes</a>
            <a href="{{ route('units') }}" class="nav-item">Units</a>
            <a href="{{ route('settings') }}" class="nav-item">Settings</a>
        </nav>
        
        <div style="margin-top: auto;">
            <a href="#" class="nav-item" onclick="logout()" style="color: #ef4444;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Sign Out
            </a>
        </div>
    </aside>

    <main class="main-content">
        <header>
            <div>
                <h1 style="font-size: 1.8rem;">Overview</h1>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Welcome back! Here's what's happening.</p>
            </div>
            <div class="user-profile">
                <div class="avatar" style="background: linear-gradient(135deg, #3b82f6, #8b5cf6);">J</div>
                <div>
                    <div style="font-weight: 500;" id="user-name">Loading...</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);" id="company-name">Company</div>
                </div>
            </div>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-title">Total Revenue</div>
                <div class="stat-value" id="stat-revenue">$0.00</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Invoices Sent</div>
                <div class="stat-value" id="stat-invoices">0</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Pending Payments</div>
                <div class="stat-value" id="stat-pending" style="color: #facc15;">$0.00</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Active Clients</div>
                <div class="stat-value" id="stat-clients">0</div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>Recent Invoices</h2>
                <a href="{{ route('invoices') }}" style="text-decoration: none; background: rgba(255,255,255,0.1); color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.9rem;">View All</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Invoice ID</th>
                        <th>Client</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="recent-invoices-body">
                    <!-- Dynamic Rows -->
                </tbody>
            </table>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const token = localStorage.getItem('auth_token');
            if(!token) {
                window.location.href = '/login';
                return;
            }

            const headers = {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            };

            // Fetch User Context
            try {
                const res = await fetch('/api/auth/user', { headers });
                if(res.ok) {
                    const user = await res.json();
                    document.getElementById('user-name').innerText = user.name;
                    if(user.current_company) {
                        document.getElementById('company-name').innerText = user.current_company.name;
                    }
                    if(user.name) {
                        document.querySelector('.avatar').innerText = user.name.charAt(0).toUpperCase();
                    }
                } else {
                    localStorage.removeItem('auth_token');
                    window.location.href = '/login';
                }
            } catch(e) { console.error(e); }

            // Fetch Dashboard Stats
            try {
                const res = await fetch('/api/dashboard', { headers });
                if(res.ok) {
                    const data = await res.json();
                    
                    // Update Stats
                    document.getElementById('stat-revenue').innerText = '$' + data.stats.total_revenue;
                    document.getElementById('stat-invoices').innerText = data.stats.invoices_count;
                    document.getElementById('stat-pending').innerText = '$' + data.stats.pending_payments;
                    document.getElementById('stat-clients').innerText = data.stats.active_clients;

                    // Update Recent Invoices
                    const tbody = document.getElementById('recent-invoices-body');
                    tbody.innerHTML = '';
                    
                    if(data.recent_invoices.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">No invoices yet.</td></tr>';
                    } else {
                        data.recent_invoices.forEach(inv => {
                            const tr = document.createElement('tr');
                            const statusColor = inv.status === 'paid' ? 'paid' : 'pending';
                            tr.innerHTML = `
                                <td style="font-weight: 500;">${inv.invoice_number}</td>
                                <td>${inv.client_name}</td>
                                <td style="font-weight: 600;">$${inv.total}</td>
                                <td style="color: var(--text-muted);">${inv.issue_date}</td>
                                <td><span class="status ${statusColor}">${inv.status.toUpperCase()}</span></td>
                            `;
                            tbody.appendChild(tr);
                        });
                    }
                }
            } catch(e) { console.error(e); }
        });

        async function logout() {
            const token = localStorage.getItem('auth_token');
            if(token) {
                await fetch('/api/auth/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });
                localStorage.removeItem('auth_token');
            }
            window.location.href = '/';
        }
    </script>
</body>
</html>
