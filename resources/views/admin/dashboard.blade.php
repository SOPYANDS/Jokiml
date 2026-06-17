<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Panel Admin') }}
        </h2>
    </x-slot>

    <div class="py-12 text-slate-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-4">Manajemen Paket Joki</h3>
                <form id="packageForm" class="space-y-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Nama Paket</label>
                            <input type="text" id="pkg_name" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Harga (Rp)</label>
                            <input type="number" id="pkg_price" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Estimasi Waktu</label>
                            <input type="text" id="pkg_estimate" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white" placeholder="Contoh: 1-2 Hari">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Deskripsi</label>
                        <textarea id="pkg_desc" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white" rows="2"></textarea>
                    </div>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-500 rounded-lg font-semibold transition-colors">Tambah Paket</button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-700 text-gray-400">
                                <th class="py-3 px-4">Nama</th>
                                <th class="py-3 px-4">Harga</th>
                                <th class="py-3 px-4">Estimasi</th>
                                <th class="py-3 px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="packagesList">
                            <tr><td colspan="4" class="text-center py-4 text-gray-400">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-4">Daftar Semua Pesanan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-700 text-gray-400">
                                <th class="py-3 px-4">Customer</th>
                                <th class="py-3 px-4">Paket (Harga)</th>
                                <th class="py-3 px-4">Akun ML</th>
                                <th class="py-3 px-4">Status / Bukti</th>
                                <th class="py-3 px-4">Aksi Status</th>
                            </tr>
                        </thead>
                        <tbody id="ordersList">
                            <tr><td colspan="5" class="text-center py-4 text-gray-400">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Bukti Pembayaran -->
    <div id="proofModal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50">
        <div class="bg-gray-800 p-6 rounded-xl w-full max-w-lg border border-gray-700 text-center">
            <h3 class="text-xl font-bold mb-4 text-white">Bukti Pembayaran</h3>
            <img id="proofImage" src="" alt="Bukti" class="max-w-full h-auto mx-auto rounded-lg mb-6 max-h-[60vh] object-contain">
            <div class="flex justify-center gap-4">
                <button type="button" onclick="closeProofModal()" class="px-4 py-2 bg-gray-600 hover:bg-gray-500 rounded-lg text-white">Tutup</button>
                <button type="button" id="btnReject" class="px-4 py-2 bg-red-600 hover:bg-red-500 rounded-lg text-white font-semibold">Tolak (Reject)</button>
                <button type="button" id="btnApprove" class="px-4 py-2 bg-green-600 hover:bg-green-500 rounded-lg text-white font-semibold">Terima (Approve)</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadPackages();
            loadOrders();

            document.getElementById('packageForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const data = {
                    name: document.getElementById('pkg_name').value,
                    price: document.getElementById('pkg_price').value,
                    estimate: document.getElementById('pkg_estimate').value,
                    description: document.getElementById('pkg_desc').value,
                };
                
                fetch('/api/admin/packages', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(data)
                })
                .then(res => res.json())
                .then(res => {
                    if (res.package) {
                        alert('Paket berhasil ditambahkan!');
                        document.getElementById('packageForm').reset();
                        loadPackages();
                    }
                });
            });
        });

        function loadPackages() {
            fetch('/api/packages', { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => {
                    const list = document.getElementById('packagesList');
                    list.innerHTML = '';
                    if (data.length === 0) {
                        list.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-gray-400">Belum ada paket.</td></tr>';
                        return;
                    }
                    data.forEach(pkg => {
                        list.innerHTML += `
                            <tr class="border-b border-gray-700/50 hover:bg-gray-700/20">
                                <td class="py-3 px-4">${pkg.name}</td>
                                <td class="py-3 px-4">Rp ${pkg.price}</td>
                                <td class="py-3 px-4">${pkg.estimate}</td>
                                <td class="py-3 px-4">
                                    <button onclick="deletePackage(${pkg.id})" class="text-xs bg-red-600 px-3 py-1 rounded text-white hover:bg-red-500">Hapus</button>
                                </td>
                            </tr>
                        `;
                    });
                });
        }

        function deletePackage(id) {
            if(!confirm('Hapus paket ini?')) return;
            fetch('/api/admin/packages/' + id, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            }).then(() => loadPackages());
        }

        function loadOrders() {
            fetch('/api/admin/orders', { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => {
                    const list = document.getElementById('ordersList');
                    list.innerHTML = '';
                    if (data.length === 0) {
                        list.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-gray-400">Belum ada pesanan.</td></tr>';
                        return;
                    }
                    data.forEach(order => {
                        let proofBtn = '-';
                        if (order.payment) {
                            let color = order.payment.status === 'Menunggu Verifikasi' ? 'bg-yellow-600' : 'bg-gray-600';
                            proofBtn = `<button onclick="viewProof(${order.id}, '${order.payment.proof}')" class="text-xs ${color} px-3 py-1 rounded text-white mt-1">Cek Bukti</button>`;
                        }
                        
                        let statuses = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Diproses', 'Selesai', 'Dibatalkan'];
                        let selectHtml = `<select onchange="updateStatus(${order.id}, this.value)" class="text-sm bg-gray-700 border-gray-600 rounded text-white p-1">`;
                        statuses.forEach(s => {
                            selectHtml += `<option value="${s}" ${order.status === s ? 'selected' : ''}>${s}</option>`;
                        });
                        selectHtml += `</select>`;

                        list.innerHTML += `
                            <tr class="border-b border-gray-700/50 hover:bg-gray-700/20">
                                <td class="py-3 px-4">${order.user.name}<br><span class="text-xs text-gray-400">${order.user.whatsapp || order.user.email}</span></td>
                                <td class="py-3 px-4">${order.package.name}<br><span class="text-xs text-gray-400">Rp ${order.total}</span></td>
                                <td class="py-3 px-4">${order.nickname}<br><span class="text-xs text-gray-400">ID: ${order.ml_id} (${order.server_id})</span></td>
                                <td class="py-3 px-4 font-semibold">${order.status}<br>${proofBtn}</td>
                                <td class="py-3 px-4">${selectHtml}</td>
                            </tr>
                        `;
                    });
                });
        }

        let currentVerifyOrderId = null;
        function viewProof(orderId, proofPath) {
            currentVerifyOrderId = orderId;
            document.getElementById('proofImage').src = '/storage/' + proofPath;
            document.getElementById('proofModal').classList.remove('hidden');
            document.getElementById('proofModal').classList.add('flex');
        }

        function closeProofModal() {
            document.getElementById('proofModal').classList.add('hidden');
            document.getElementById('proofModal').classList.remove('flex');
            currentVerifyOrderId = null;
        }

        document.getElementById('btnApprove').addEventListener('click', () => verifyPayment('approve'));
        document.getElementById('btnReject').addEventListener('click', () => verifyPayment('reject'));

        function verifyPayment(action) {
            if(!currentVerifyOrderId) return;
            fetch(`/api/admin/orders/${currentVerifyOrderId}/verify`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ action })
            })
            .then(res => res.json())
            .then(() => {
                alert('Berhasil');
                closeProofModal();
                loadOrders();
            });
        }

        function updateStatus(orderId, status) {
            fetch(`/api/admin/orders/${orderId}/status`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ status })
            })
            .then(res => res.json())
            .then(() => {
                loadOrders();
            });
        }
    </script>
</x-app-layout>
