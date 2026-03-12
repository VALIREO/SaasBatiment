<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Taxes - Invoice SaaS</title>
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
        body { background-color: var(--bg-color); color: var(--text-main); display: flex; min-height: 100vh; }
        body::before {
            content: ''; position: fixed; top: -200px; left: -200px; width: 600px; height: 600px;
            border-radius: 50%; filter: blur(140px); z-index: -1; background: rgba(59, 130, 246, 0.15);
        }

        /* Sidebar */
        .sidebar {
            width: 260px; background: var(--surface-color); border-right: 1px solid var(--glass-border);
            backdrop-filter: blur(24px); padding: 1.5rem; display: flex; flex-direction: column;
            position: fixed; height: 100vh; left: 0; top: 0; z-index: 50;
        }
        .logo {
            font-size: 1.5rem; font-weight: 700; background: var(--accent-gradient);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 3rem;
        }
        .nav-item {
            padding: 0.8rem 1rem; border-radius: 8px; color: var(--text-muted); text-decoration: none;
            display: flex; align-items: center; gap: 0.75rem; transition: all 0.3s; margin-bottom: 0.5rem; font-weight: 500;
        }
        .nav-item.active, .nav-item:hover { background: rgba(59, 130, 246, 0.1); color: var(--text-main); }
        .nav-item.active { border-left: 3px solid var(--accent-primary); border-radius: 0 8px 8px 0; }

        /* Main Content */
        .main-content { margin-left: 260px; flex: 1; padding: 2rem 3rem; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; }

        .btn-primary {
            background: var(--accent-gradient); color: white; border: none; padding: 0.75rem 1.5rem;
            border-radius: 8px; font-weight: 500; cursor: pointer; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5); }

        .table-container {
            background: var(--surface-color); border: 1px solid var(--glass-border);
            border-radius: 12px; backdrop-filter: blur(12px); padding: 1.5rem;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid var(--glass-border); }
        th { color: var(--text-muted); font-weight: 500; font-size: 0.9rem; }

        .badge {
            padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600;
        }
        .badge-percentage { background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.2); }
        .badge-fixed { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; border: 1px solid rgba(139, 92, 246, 0.2); }

        /* Modal */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; z-index: 1000;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: #0f172a; border: 1px solid var(--glass-border); border-radius: 16px;
            width: 100%; max-width: 450px; padding: 2rem;
        }
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: #cbd5e1; }
        .form-control {
            width: 100%; padding: 0.75rem 1rem; background: var(--input-bg);
            border: 1px solid var(--glass-border); border-radius: 8px; color: white; outline: none;
        }
        .modal-footer { display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; }
    </style>
</head>
<body>
    @include('partials.notifications')
    <aside class="sidebar">
        <a href="/" class="logo">InvoiceSaaS</a>
        <nav>
            <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
            <a href="{{ route('clients') }}" class="nav-item">Clients</a>
            <a href="{{ route('invoices') }}" class="nav-item">Invoices</a>
            <a href="{{ route('payments') }}" class="nav-item">Payments</a>
            <a href="{{ route('products') }}" class="nav-item">Products</a>
            <a href="{{ route('quotes') }}" class="nav-item">Quotes</a>
            <a href="{{ route('taxes') }}" class="nav-item active">Taxes</a>
            <a href="{{ route('units') }}" class="nav-item">Units</a>
            <a href="{{ route('settings') }}" class="nav-item">Settings</a>
        </nav>
    </aside>

    <main class="main-content">
        <header>
            <div>
                <h1>Tax Configuration</h1>
                <p style="color: var(--text-muted);">Manage rates for your invoices.</p>
            </div>
            <button class="btn-primary" onclick="openModal()">Add New Tax</button>
        </header>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tax Name</th>
                        <th>Rate</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="taxesTable"></tbody>
            </table>
        </div>
    </main>

    <div class="modal-overlay" id="taxModal">
        <div class="modal">
            <h2 id="modalTitle" style="margin-bottom: 1.5rem;">Add New Tax</h2>
            <form id="taxForm" onsubmit="saveTax(event)">
                <input type="hidden" id="taxId">
                <div class="form-group">
                    <label class="form-label">Tax Name</label>
                    <input type="text" id="taxName" class="form-control" placeholder="VAT 20%" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <select id="taxType" class="form-control">
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed Amount</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Rate</label>
                    <input type="number" id="taxRate" class="form-control" step="0.01" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-primary" style="background: rgba(255,255,255,0.1); color: white;" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-primary" id="saveBtn">Save Tax</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function getHeaders() {
            const token = localStorage.getItem('auth_token');
            return { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'Accept': 'application/json' };
        }

        async function fetchTaxes() {
            const res = await fetch('/api/taxes', { headers: getHeaders() });
            const data = await res.json();
            const tbody = document.getElementById('taxesTable');
            tbody.innerHTML = '';
            
            data.data.forEach(tax => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${tax.name}</td>
                    <td>${tax.rate}${tax.type === 'percentage' ? '%' : ''}</td>
                    <td><span class="badge badge-${tax.type}">${tax.type.toUpperCase()}</span></td>
                    <td>
                        <button onclick='editTax(${JSON.stringify(tax)})' style="background: none; border: none; color: #3b82f6; cursor: pointer;">Edit</button>
                        <button onclick="deleteTax(${tax.id})" style="background: none; border: none; color: #ef4444; cursor: pointer; margin-left: 1rem;">Delete</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function openModal() {
            document.getElementById('taxForm').reset();
            document.getElementById('taxId').value = '';
            document.getElementById('modalTitle').innerText = 'Add New Tax';
            document.getElementById('taxModal').classList.add('active');
        }

        function closeModal() { document.getElementById('taxModal').classList.remove('active'); }

        function editTax(tax) {
            document.getElementById('taxId').value = tax.id;
            document.getElementById('taxName').value = tax.name;
            document.getElementById('taxType').value = tax.type;
            document.getElementById('taxRate').value = tax.rate;
            document.getElementById('modalTitle').innerText = 'Edit Tax';
            document.getElementById('taxModal').classList.add('active');
        }

        async function saveTax(e) {
            e.preventDefault();
            const id = document.getElementById('taxId').value;
            const payload = {
                name: document.getElementById('taxName').value,
                type: document.getElementById('taxType').value,
                rate: document.getElementById('taxRate').value
            };
            
            const url = id ? `/api/taxes/${id}` : '/api/taxes';
            const method = id ? 'PUT' : 'POST';
            
            const res = await fetch(url, { method, headers: getHeaders(), body: JSON.stringify(payload) });
            if(res.ok) {
                closeModal();
                fetchTaxes();
                showToast(id ? 'Tax updated' : 'Tax created');
            } else {
                showToast('Failed to save tax', 'error');
            }
        }

        async function deleteTax(id) {
            if(await showConfirm({ title: 'Delete Tax', text: 'Remove this tax rate?' })) {
                const res = await fetch(`/api/taxes/${id}`, { method: 'DELETE', headers: getHeaders() });
                if(res.ok) {
                    fetchTaxes();
                    showToast('Tax deleted');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', fetchTaxes);
    </script>
</body>
</html>
