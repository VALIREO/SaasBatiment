<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Settings - Invoice SaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0b0f19;
            --surface-color: rgba(15, 23, 42, 0.6);
            --glass-border: rgba(255, 255, 255, 0.08);
            --accent-primary: #3b82f6;
            --accent-gradient: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            --text-main: #ffffff;
            --text-muted: #94a3b8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); display: flex; min-height: 100vh; }
        
        .sidebar {
            width: 260px; background: var(--surface-color); border-right: 1px solid var(--glass-border);
            backdrop-filter: blur(24px); padding: 1.5rem; display: flex; flex-direction: column;
            position: fixed; height: 100vh;
        }
        .nav-item {
            padding: 0.8rem 1rem; border-radius: 8px; color: var(--text-muted); text-decoration: none;
            display: flex; align-items: center; gap: 0.75rem; transition: all 0.3s; margin-bottom: 0.5rem;
        }
        .nav-item:hover, .nav-item.active { background: rgba(59, 130, 246, 0.1); color: var(--text-main); }

        .main-content { margin-left: 260px; flex: 1; padding: 2rem 3rem; }
        
        .card {
            background: var(--surface-color); border: 1px solid var(--glass-border);
            border-radius: 16px; padding: 2rem; backdrop-filter: blur(12px); margin-bottom: 2rem;
        }
        
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--text-muted); }
        .form-control {
            width: 100%; padding: 0.75rem 1rem; background: rgba(15, 23, 42, 0.8);
            border: 1px solid var(--glass-border); border-radius: 8px; color: white; outline: none;
        }
        
        .btn-primary {
            background: var(--accent-gradient); color: white; border: none; padding: 0.75rem 1.5rem;
            border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;
        }
        
        .company-badge {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1rem; background: rgba(255,255,255,0.03); border-radius: 12px; margin-bottom: 1rem;
            border: 1px solid var(--glass-border);
        }
        .current-tag {
            font-size: 0.7rem; background: rgba(16, 185, 129, 0.1); color: #10b981;
            padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(16, 185, 129, 0.2);
        }
    </style>
</head>
<body>
    @include('partials.notifications')
    <aside class="sidebar">
        <a href="/" style="font-size: 1.5rem; font-weight: 700; color: white; text-decoration: none; margin-bottom: 3rem; display: block;">InvoiceSaaS</a>
        <nav>
            <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
            <a href="{{ route('clients') }}" class="nav-item">Clients</a>
            <a href="{{ route('invoices') }}" class="nav-item">Invoices</a>
            <a href="{{ route('payments') }}" class="nav-item">Payments</a>
            <a href="{{ route('products') }}" class="nav-item">Products</a>
            <a href="{{ route('quotes') }}" class="nav-item">Quotes</a>
            <a href="{{ route('settings') }}" class="nav-item active">Settings</a>
        </nav>
    </aside>

    <main class="main-content">
        <h1 style="margin-bottom: 2rem;">Settings</h1>

        <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 2rem;">
            <!-- Active Company Settings -->
            <div>
                <section class="card">
                    <h2 style="margin-bottom: 1.5rem;">Company Profile</h2>
                    <form id="companyForm" onsubmit="updateCompany(event)">
                        <div class="form-group">
                            <label class="form-label">Business Name</label>
                            <input type="text" id="compName" class="form-control" required>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" id="compEmail" class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone</label>
                                <input type="text" id="compPhone" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <textarea id="compAddress" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Save Changes</button>
                    </form>
                </section>
            </div>

            <!-- Manage Companies -->
            <div>
                <section class="card">
                    <h2 style="margin-bottom: 1.5rem;">My Companies</h2>
                    <div id="companiesList"></div>
                    <hr style="border: none; border-top: 1px solid var(--glass-border); margin: 1.5rem 0;">
                    <h3 style="font-size: 1rem; margin-bottom: 1rem;">Add New Company</h3>
                    <form id="newCompanyForm" onsubmit="createCompany(event)">
                        <div class="form-group">
                            <input type="text" id="newName" class="form-control" placeholder="Company Name" required>
                        </div>
                        <button type="submit" class="btn-primary" style="width: 100%;">Create Company</button>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <script>
        function getHeaders() {
            return {
                'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            };
        }

        async function loadData() {
            // Load current user/company
            const userRes = await fetch('/api/auth/user', { headers: getHeaders() });
            const user = await userRes.json();
            const current = user.current_company;

            if (current) {
                document.getElementById('compName').value = current.name || '';
                document.getElementById('compEmail').value = current.email || '';
                document.getElementById('compPhone').value = current.phone || '';
                document.getElementById('compAddress').value = current.address || '';
            }

            // Load all companies
            const compRes = await fetch('/api/companies', { headers: getHeaders() });
            const comps = await compRes.json();
            const list = document.getElementById('companiesList');
            list.innerHTML = '';
            
            comps.data.forEach(c => {
                const isCurrent = c.id === user.current_company_id;
                const div = document.createElement('div');
                div.className = 'company-badge';
                div.innerHTML = `
                    <div>
                        <div style="font-weight: 600;">${c.name}</div>
                        ${isCurrent ? '<span class="current-tag">Active</span>' : ''}
                    </div>
                    ${!isCurrent ? `<button onclick="switchCompany(${c.id})" style="background: none; border: 1px solid #3b82f6; color: #3b82f6; padding: 4px 10px; border-radius: 6px; cursor: pointer; font-size: 0.8rem;">Switch</button>` : ''}
                `;
                list.appendChild(div);
            });
        }

        async function updateCompany(e) {
            e.preventDefault();
            const payload = {
                name: document.getElementById('compName').value,
                email: document.getElementById('compEmail').value,
                phone: document.getElementById('compPhone').value,
                address: document.getElementById('compAddress').value,
            };
            const res = await fetch('/api/companies/current', {
                method: 'PUT',
                headers: getHeaders(),
                body: JSON.stringify(payload)
            });
            if (res.ok) {
                showToast('Company profile updated');
                loadData();
            }
        }

        async function createCompany(e) {
            e.preventDefault();
            const res = await fetch('/api/companies', {
                method: 'POST',
                headers: getHeaders(),
                body: JSON.stringify({ name: document.getElementById('newName').value })
            });
            if (res.ok) {
                document.getElementById('newCompanyForm').reset();
                showToast('New company created and selected');
                loadData();
            }
        }

        async function switchCompany(id) {
            const res = await fetch(`/api/companies/${id}/switch`, {
                method: 'POST',
                headers: getHeaders()
            });
            if (res.ok) {
                showToast('Switched company successfully');
                loadData();
            }
        }

        document.addEventListener('DOMContentLoaded', loadData);
    </script>
</body>
</html>
