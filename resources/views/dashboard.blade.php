<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 text-slate-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-4">Buat Pesanan Baru</h3>
                <form id="orderForm" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Pilih Paket</label>
                            <select id="package_id" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white" required>
                                <option value="">Pilih Paket...</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">ID Mobile Legends</label>
                            <input type="text" id="ml_id" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Server ID</label>
                            <input type="text" id="server_id" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Nickname</label>
                            <input type="text" id="nickname" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea id="note" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white" rows="2"></textarea>
                    </div>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-500 rounded-lg font-semibold transition-colors">Pesan Joki</button>
                </form>
            </div>

            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-4">Riwayat Pesanan Anda</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-700 text-gray-400">
                                <th class="py-3 px-4">Paket</th>
                                <th class="py-3 px-4">Harga</th>
                                <th class="py-3 px-4">Nickname</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Aksi</th>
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

    <!-- Modal Upload Bukti -->
    <div id="uploadModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-gray-800 p-6 rounded-xl w-full max-w-md border border-gray-700">
            <h3 class="text-xl font-bold mb-4 text-white">Upload Bukti Pembayaran</h3>
            <form id="uploadForm">
                <input type="hidden" id="upload_order_id">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1 text-gray-300">File Gambar (Max 2MB)</label>
                    <input type="file" id="proof" accept="image/*" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white" required>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-600 hover:bg-gray-500 rounded-lg text-white">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-500 rounded-lg text-white font-semibold">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadPackages();
            loadOrders();

            document.getElementById('orderForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const data = {
                    package_id: document.getElementById('package_id').value,
                    ml_id: document.getElementById('ml_id').value,
                    server_id: document.getElementById('server_id').value,
                    nickname: document.getElementById('nickname').value,
                    note: document.getElementById('note').value,
                };
                
                fetch('/api/orders', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(data)
                })
                .then(res => res.json())
                .then(res => {
                    if (res.order) {
                        alert('Pesanan berhasil dibuat! Silakan upload bukti pembayaran.');
                        document.getElementById('orderForm').reset();
                        loadOrders();
                    } else {
                        alert(res.message || 'Gagal membuat pesanan');
                    }
                });
            });

            document.getElementById('uploadForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const orderId = document.getElementById('upload_order_id').value;
                const fileInput = document.getElementById('proof');
                const formData = new FormData();
                formData.append('proof', fileInput.files[0]);

                fetch(`/api/orders/${orderId}/payment`, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData
                })
                .then(res => res.json())
                .then(res => {
                    if (res.payment) {
                        alert('Bukti pembayaran berhasil diupload!');
                        closeModal();
                        loadOrders();
                    } else {
                        alert(res.message || 'Gagal mengupload bukti');
                    }
                });
            });
        });

        function loadPackages() {
            fetch('/api/packages', { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => {
                    const select = document.getElementById('package_id');
                    data.forEach(pkg => {
                        select.innerHTML += `<option value="${pkg.id}">${pkg.name} - Rp ${pkg.price}</option>`;
                    });
                });
        }

        function loadOrders() {
            fetch('/api/orders', { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => {
                    const list = document.getElementById('ordersList');
                    list.innerHTML = '';
                    if (data.length === 0) {
                        list.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-gray-400">Belum ada pesanan.</td></tr>';
                        return;
                    }
                    data.forEach(order => {
                        let actionBtn = '-';
                        if (order.status === 'Menunggu Pembayaran') {
                            actionBtn = `<button onclick="openModal(${order.id})" class="text-xs bg-green-600 px-3 py-1 rounded text-white hover:bg-green-500">Upload Bayar</button>`;
                        }
                        
                        let statusColor = 'text-gray-400';
                        if(order.status === 'Menunggu Verifikasi') statusColor = 'text-yellow-400';
                        if(order.status === 'Diproses') statusColor = 'text-blue-400';
                        if(order.status === 'Selesai') statusColor = 'text-green-400';

                        list.innerHTML += `
                            <tr class="border-b border-gray-700/50 hover:bg-gray-700/20">
                                <td class="py-3 px-4">${order.package.name}</td>
                                <td class="py-3 px-4">Rp ${order.total}</td>
                                <td class="py-3 px-4">${order.nickname} (${order.server_id})</td>
                                <td class="py-3 px-4 font-semibold ${statusColor}">${order.status}</td>
                                <td class="py-3 px-4">${actionBtn}</td>
                            </tr>
                        `;
                    });
                });
        }

        function openModal(orderId) {
            document.getElementById('upload_order_id').value = orderId;
            document.getElementById('uploadModal').classList.remove('hidden');
            document.getElementById('uploadModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('uploadModal').classList.add('hidden');
            document.getElementById('uploadModal').classList.remove('flex');
        }
    </script>
</x-app-layout>
