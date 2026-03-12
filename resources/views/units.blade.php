<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Units - Invoice SaaS</title>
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

        /* Modal */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; z-index: 1000;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: #0f172a; border: 1px solid var(--glass-border); border-radius: 16px;
            width: 100%; max-width: 400px; padding: 2rem;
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
            <a href="{{ route('taxes') }}" class="nav-item">Taxes</a>
            <a href="{{ route('units') }}" class="nav-item active">Units</a>
            <a href="{{ route('settings') }}" class="nav-item">Settings</a>
        </nav>
    </aside>

    <main class="main-content">
        <header>
            <div>
                <h1>Measurement Units</h1>
                <p style="color: var(--text-muted);">Manage units like Hours, Pieces, kg, etc.</p>
            </div>
            <button class="btn-primary" onclick="openModal()">Add New Unit</button>
        </header>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Unit Name</th>
                        <th>Short Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="unitsTable"></tbody>
            </table>
        </div>
    </main>

    <div class="modal-overlay" id="unitModal">
        <div class="modal">
            <h2 id="modalTitle" style="margin-bottom: 1.5rem;">Add New Unit</h2>
            <form id="unitForm" onsubmit="saveUnit(event)">
                <input type="hidden" id="unitId">
                <div class="form-group">
                    <label class="form-label">Unit Full Name</label>
                    <input type="text" id="unitName" class="form-control" placeholder="Hours" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Short Name (Code)</label>
                    <input type="text" id="unitShort" class="form-control" placeholder="hrs" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-primary" style="background: rgba(255,255,255,0.1); color: white;" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-primary" id="saveBtn">Save Unit</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function getHeaders() {
            const token = localStorage.getItem('auth_token');
            return { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'Accept': 'application/json' };
        }

        async function fetchUnits() {
            const res = await fetch('/api/units', { headers: getHeaders() });
            const data = await res.json();
            const tbody = document.getElementById('unitsTable');
            tbody.innerHTML = '';
            
            data.data.forEach(unit => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${unit.name}</td>
                    <td>${unit.short_name}</td>
                    <td>
                        <button onclick='editUnit(${JSON.stringify(unit)})' style="background: none; border: none; color: #3b82f6; cursor: pointer;">Edit</button>
                        <button onclick="deleteUnit(${unit.id})" style="background: none; border: none; color: #ef4444; cursor: pointer; margin-left: 1rem;">Delete</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function openModal() {
            document.getElementById('unitForm').reset();
            document.getElementById('unitId').value = '';
            document.getElementById('modalTitle').innerText = 'Add New Unit';
            document.getElementById('unitModal').classList.add('active');
        }

        function closeModal() { document.getElementById('unitModal').classList.remove('active'); }

        function editUnit(unit) {
            document.getElementById('unitId').value = unit.id;
            document.getElementById('unitName').value = unit.name;
            document.getElementById('unitShort').value = unit.short_name;
            document.getElementById('modalTitle').innerText = 'Edit Unit';
            document.getElementById('unitModal').classList.add('active');
        }

        async function saveUnit(e) {
            e.preventDefault();
            const id = document.getElementById('unitId').value;
            const payload = {
                name: document.getElementById('unitName').value,
                short_name: document.getElementById('unitShort').value
            };
            
            const url = id ? `/api/units/${id}` : '/api/units';
            const method = id ? 'PUT' : 'POST';
            
            const res = await fetch(url, { method, headers: getHeaders(), body: JSON.stringify(payload) });
            if(res.ok) {
                closeModal();
                fetchUnits();
                showToast(id ? 'Unit updated' : 'Unit created');
            } else {
                showToast('Failed to save unit', 'error');
            }
        }

        async function deleteUnit(id) {
            if(await showConfirm({ title: 'Delete Unit', text: 'Remove this measurement unit?' })) {
                const res = await fetch(`/api/units/${id}`, { method: 'DELETE', headers: getHeaders() });
                if(res.ok) {
                    fetchUnits();
                    showToast('Unit deleted');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', fetchUnits);
    </script>
</body>
</html>
