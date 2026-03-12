<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clients - Invoice SaaS</title>
    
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
            --accent-gradient: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-secondary) 100%);
            --glass-border: rgba(255, 255, 255, 0.08);
            --input-bg: rgba(15, 23, 42, 0.6);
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
            z-index: 50;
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

        .btn-primary {
            background: var(--accent-gradient);
            color: white; border: none; padding: 0.75rem 1.5rem;
            border-radius: 8px; font-weight: 500; cursor: pointer;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px); box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
        }

        .btn-secondary {
            background: transparent; color: var(--text-main);
            border: 1px solid var(--glass-border); padding: 0.75rem 1.5rem;
            border-radius: 8px; font-weight: 500; cursor: pointer;
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.05);
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239,68,68,0.2);
            padding: 0.4rem 0.8rem; border-radius: 6px; cursor: pointer; transition: all 0.3s;
        }
        .btn-danger:hover { background: rgba(239, 68, 68, 0.2); }

        .btn-edit {
            background: rgba(255, 255, 255, 0.1); color: white; border: 1px solid var(--glass-border);
            padding: 0.4rem 0.8rem; border-radius: 6px; cursor: pointer; transition: all 0.3s;
        }
        .btn-edit:hover { background: rgba(255, 255, 255, 0.15); }

        /* Table container */
        .table-container {
            background: var(--surface-color);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            backdrop-filter: blur(12px);
            padding: 1.5rem;
            overflow-x: auto;
        }

        .search-bar {
            width: 100%; max-width: 300px;
            padding: 0.75rem 1rem; margin-bottom: 1.5rem;
            background: var(--input-bg); border: 1px solid var(--glass-border);
            border-radius: 8px; color: white; font-size: 0.95rem;
            outline: none; transition: border-color 0.3s;
        }
        .search-bar:focus { border-color: var(--accent-primary); }

        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid var(--glass-border); }
        th { color: var(--text-muted); font-weight: 500; font-size: 0.9rem; }
        td { font-size: 0.95rem; }

        .type-badge {
            padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.8rem; font-weight: 500;
        }
        .type-badge.company { background: rgba(139, 92, 246, 0.1); color: #c4b5fd; border: 1px solid rgba(139,92,246,0.2); }
        .type-badge.individual { background: rgba(59, 130, 246, 0.1); color: #93c5fd; border: 1px solid rgba(59,130,246,0.2); }

        .actions { display: flex; gap: 0.5rem; }

        /* Modal Styles */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px);
            display: flex; align-items: center; justify-content: center;
            z-index: 100; opacity: 0; pointer-events: none; transition: opacity 0.3s;
        }

        .modal-overlay.active { opacity: 1; pointer-events: all; }

        .modal {
            background: #0f172a; border: 1px solid var(--glass-border);
            border-radius: 16px; width: 100%; max-width: 600px; max-height: 90vh;
            overflow-y: auto; padding: 2rem; transform: translateY(20px); transition: transform 0.3s;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }

        .modal-overlay.active .modal { transform: translateY(0); }

        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .modal-title { font-size: 1.5rem; font-weight: 600; }
        .close-btn { background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.5rem; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        .form-group.full { grid-column: 1 / -1; }
        
        .form-label { display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: #cbd5e1; font-weight: 500; }
        .form-control {
            width: 100%; padding: 0.75rem 1rem; background: var(--input-bg);
            border: 1px solid var(--glass-border); border-radius: 8px; color: white;
            font-size: 1rem; outline: none; transition: border-color 0.3s;
        }
        .form-control:focus { border-color: var(--accent-primary); }
        
        .modal-footer { margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--glass-border); padding-top: 1.5rem; }

        .loading-spinner {
            display: none; border: 3px solid rgba(255,255,255,0.1);
            border-top: 3px solid var(--accent-primary); border-radius: 50%;
            width: 24px; height: 24px; animation: spin 1s linear infinite; margin: 2rem auto;
        }

        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Empty state */
        .empty-state { text-align: center; padding: 3rem 1rem; color: var(--text-muted); }
    </style>
</head>
<body>
    @include('partials.notifications')
    <aside class="sidebar">
        <a href="/" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #3b82f6;">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            InvoiceSaaS
        </a>

        <nav>
            <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
            <a href="{{ route('clients') }}" class="nav-item active">Clients</a>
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
                <h1 style="font-size: 1.8rem;">Clients Management</h1>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Manage your business clients and contacts.</p>
            </div>
            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <button class="btn-secondary" onclick="exportClients()" style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; padding: 0.6rem 1.2rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Export CSV
                </button>
                <button class="btn-primary" onclick="openModal()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Add Client
                </button>
            </div>
        </header>

        <div class="table-container">
            <input type="text" id="searchInput" class="search-bar" placeholder="Search clients by name or email..." onkeyup="debounceFetchClients()">
            
            <div id="loading" class="loading-spinner"></div>
            
            <table id="clientsTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="clientsTableBody">
                    <!-- Dynamic Data Goes Here -->
                </tbody>
            </table>
            
            <div id="emptyState" class="empty-state" style="display: none;">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="margin-bottom: 1rem; opacity: 0.5;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <h3>No clients found</h3>
                <p>Get started by adding a new client to your account.</p>
            </div>
        </div>
    </main>

    <!-- Client Modal -->
    <div class="modal-overlay" id="clientModal">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">Add New Client</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="clientForm" onsubmit="saveClient(event)">
                <input type="hidden" id="clientId">
                
                <div class="form-grid">
                    <div class="form-group full">
                        <label class="form-label">Client Type</label>
                        <select class="form-control" id="clientType" required>
                            <option value="company">Business/Company</option>
                            <option value="individual">Individual</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Name</label>
                        <input type="text" id="clientName" class="form-control" required placeholder="John Doe or Acme Inc">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" id="clientEmail" class="form-control" placeholder="contact@company.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" id="clientPhone" class="form-control" placeholder="+1 234 567 890">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tax Number / VAT</label>
                        <input type="text" id="clientTaxNumber" class="form-control" placeholder="VAT-12345678">
                    </div>

                    <div class="form-group full">
                        <label class="form-label">Address</label>
                        <input type="text" id="clientAddress" class="form-control" placeholder="123 Business Avenue, Suite 100">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-primary" id="saveBtn">Save Client</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let searchTimeout = null;
        
        function getHeaders() {
            const token = localStorage.getItem('auth_token');
            if(!token) { window.location.href = '/login'; }
            return {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            fetchClients();
        });

        function debounceFetchClients() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(fetchClients, 500);
        }

        async function fetchClients() {
            const searchQuery = document.getElementById('searchInput').value;
            const tbody = document.getElementById('clientsTableBody');
            const loading = document.getElementById('loading');
            const table = document.getElementById('clientsTable');
            const emptyState = document.getElementById('emptyState');
            
            tbody.innerHTML = '';
            table.style.display = 'none';
            emptyState.style.display = 'none';
            loading.style.display = 'block';

            try {
                let url = '/api/clients';
                if (searchQuery) url += `?search=${encodeURIComponent(searchQuery)}`;

                const res = await fetch(url, { headers: getHeaders() });
                
                if(res.status === 401) { window.location.href = '/login'; return; }
                
                const data = await res.json();
                
                loading.style.display = 'none';

                if(data.data && data.data.length > 0) {
                    table.style.display = 'table';
                    data.data.forEach(client => {
                        const tr = document.createElement('tr');
                        const typeClass = client.type === 'company' ? 'company' : 'individual';
                        const typeLabel = client.type === 'company' ? 'Company' : 'Individual';
                        
                        tr.innerHTML = `
                            <td style="font-weight: 500;">${client.name}</td>
                            <td><span class="type-badge ${typeClass}">${typeLabel}</span></td>
                            <td style="color: var(--text-muted);">${client.email || '-'}</td>
                            <td style="color: var(--text-muted);">${client.phone || '-'}</td>
                            <td class="actions">
                                <button class="btn-edit" onclick='editClient(${JSON.stringify(client).replace(/'/g, "&#39;")})'>Edit</button>
                                <button class="btn-danger" onclick="deleteClient(${client.id}, '${client.name.replace(/'/g, "\\'")}')">Delete</button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });
                } else {
                    emptyState.style.display = 'block';
                }
            } catch(e) {
                console.error(e);
                showToast('Failed to load clients', 'error');
                loading.style.display = 'none';
            }
        }

        function openModal() {
            document.getElementById('clientForm').reset();
            document.getElementById('clientId').value = '';
            document.getElementById('modalTitle').innerText = 'Add New Client';
            document.getElementById('clientModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('clientModal').classList.remove('active');
        }

        function editClient(client) {
            document.getElementById('clientId').value = client.id;
            document.getElementById('clientType').value = client.type;
            document.getElementById('clientName').value = client.name;
            document.getElementById('clientEmail').value = client.email || '';
            document.getElementById('clientPhone').value = client.phone || '';
            document.getElementById('clientTaxNumber').value = client.tax_number || '';
            document.getElementById('clientAddress').value = client.address || '';
            
            document.getElementById('modalTitle').innerText = 'Edit Client';
            document.getElementById('clientModal').classList.add('active');
        }

        async function saveClient(e) {
            e.preventDefault();
            const btn = document.getElementById('saveBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = 'Saving...';
            btn.disabled = true;

            const id = document.getElementById('clientId').value;
            const payload = {
                type: document.getElementById('clientType').value,
                name: document.getElementById('clientName').value,
                email: document.getElementById('clientEmail').value,
                phone: document.getElementById('clientPhone').value,
                tax_number: document.getElementById('clientTaxNumber').value,
                address: document.getElementById('clientAddress').value
            };

            const isEdit = !!id;
            const url = isEdit ? `/api/clients/${id}` : '/api/clients';
            const method = isEdit ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: getHeaders(),
                    body: JSON.stringify(payload)
                });
                
                if (res.ok) {
                    closeModal();
                    fetchClients();
                    showToast(isEdit ? 'Client updated successfully' : 'Client added successfully');
                } else {
                    const error = await res.json();
                    showToast(error.message || 'Validation Failed', 'error');
                }
            } catch(err) {
                showToast('Error processing request.', 'error');
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }

        async function deleteClient(id, name) {
            const confirmed = await showConfirm({
                title: 'Delete Client',
                text: `Are you sure you want to delete client "${name}"? This action cannot be undone.`,
                yesText: 'Delete Client',
                danger: true
            });

            if(confirmed) {
                try {
                    const res = await fetch(`/api/clients/${id}`, {
                        method: 'DELETE',
                        headers: getHeaders()
                    });
                    
                    if (res.ok) {
                        fetchClients();
                        showToast('Client deleted successfully');
                    } else {
                        showToast('Failed to delete client', 'error');
                    }
                } catch(e) {
                    showToast('Error deleting client.', 'error');
                }
            }
        }

        async function logout() {
            const token = localStorage.getItem('auth_token');
            if(token) {
                await fetch('/api/auth/logout', { method: 'POST', headers: getHeaders() });
                localStorage.removeItem('auth_token');
            }
            window.location.href = '/';
        }

        async function exportClients() {
            const token = localStorage.getItem('auth_token');
            try {
                const res = await fetch('/api/reports/clients/export', {
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'text/csv' }
                });
                if (!res.ok) { showToast('Export failed. Try again.', 'error'); return; }
                const blob = await res.blob();
                const a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = `clients_${new Date().toISOString().slice(0,10)}.csv`;
                a.click();
                URL.revokeObjectURL(a.href);
                showToast('Export started!');
            } catch(e) { showToast('Export error.', 'error'); }
        }
    </script>
</body>
</html>
