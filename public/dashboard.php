<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

protectRoute();
$user = getCurrentUser();

// Ambil data dashboard
$data = getDashboardData($user['id']);
$transactions = getTransactions($user['id']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#171717">
    <link rel="icon" type="image/x-icon" href="./favicon.ico">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Bocoralus">
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="manifest" href="./manifest.json">
    <link rel="apple-touch-icon" href="./icons/icon-192.png">
    <title><?= $_ENV['APP_NAME'] ?? 'Catatan Keuangan' ?> | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sanchez&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Zalando+Sans:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
             font-family: 'Zalando Sans', 'Zalando Sans SemiExpanded', sans-serif; 
            background: #f5f5f5;
        }
        #app-splash {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
            z-index: 99999;
            transition: opacity .35s ease;
        }
        #app-splash .splash-inner { text-align: center; }
        #app-splash img{ width: 110px; height: 110px; object-fit: contain; }
        #app-splash h2{ margin-top: 8px; font-size:18px; color:#171717; font-weight:700; }

        .modal-overlay {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            animation: slideUp 0.3s ease-out;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 2px;
        }

        .category-option {
            border-color: #e5e5e5;
        }

        .category-option.active {
            border-color: #1a1a1a;
            background-color: #fafafa;
        }

        .btn-loading {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Style untuk input nominal */
        #amountInput {
            font-size: 18px;
            letter-spacing: 0.5px;
        }

        #amountInput::placeholder {
            font-size: 16px;
            letter-spacing: normal;
        }
    </style>
</head>

<body>
    <!-- App Splash -->
    <div id="app-splash" aria-hidden="true">
        <div class="splash-inner">
            <img src="./icons/icon-512.png" alt="Bocoralus">
            <h2>Bocoralus</h2>
        </div>
    </div>
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-md mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                 <img style="width: 40px;" src="./icons/icon-192.png" alt="Bocoralus Logo">
                <h1 class="text-lg font-bold text-neutral-800">Bocoralus</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-neutral-600">Hi, <?= htmlspecialchars($user['name']) ?></span>
                <a href="logout.php" class="text-neutral-500 hover:text-neutral-700">
                    <i class="fas fa-sign-out-alt text-lg"></i>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-md mx-auto px-4 pb-20 pt-4">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 gap-3 mb-6">
            <div class="bg-white rounded-xl shadow-sm p-4">
                <p class="text-xs text-neutral-500 mb-1">Balance</p>
                <p class="text-2xl sm:text-3xl md:text-4xl font-bold text-neutral-800" id="balance">
                    Rp <?= number_format($data['balance'] ?? 0, 0, ',', '.') ?>
                </p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 mb-6">
            <div class="bg-white rounded-xl shadow-sm p-4 text-center">
                <p class="text-xs text-neutral-500 mb-1">Cash Inflow</p>
                <p class="text-base font-bold text-emerald-600" id="totalIncome">
                    Rp <?= number_format($data['total_income'] ?? 0, 0, ',', '.') ?>
                </p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center">
                <p class="text-xs text-neutral-500 mb-1">Cash Outflow</p>
                <p class="text-base font-bold text-red-600" id="totalExpense">
                    Rp <?= number_format($data['total_expense'] ?? 0, 0, ',', '.') ?>
                </p>
            </div>
        </div>

        <!-- Tombol Tambah -->
        <button onclick="openAddModal()"
            class="w-full bg-neutral-800 hover:bg-neutral-700 text-white font-medium py-3 rounded-xl flex items-center justify-center gap-2 transition duration-200 mb-6">
            <i class="fas fa-plus-circle"></i>
            New Transaction
        </button>

        <!-- List Transaksi -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-neutral-100 flex justify-between items-center">
                <h2 class="font-semibold text-neutral-800 text-sm">
                    <i class="fas fa-list-ul mr-2"></i>Current Transactions
                </h2>
                <span class="text-xs text-neutral-500"><?= count($transactions) ?> transaction(s)</span>
            </div>

            <div class="divide-y divide-neutral-100" id="transactionList">
                <?php if (empty($transactions)): ?>
                    <div class="px-4 py-8 text-center text-neutral-400 text-sm">
                        <i class="fas fa-inbox text-3xl block mb-2"></i>
                        Transaction not yet.
                    </div>
                <?php else: ?>
                    <?php foreach ($transactions as $t): ?>
                        <div class="px-4 py-3 hover:bg-neutral-50 transition cursor-pointer"
                            onclick="openDetailModal(<?= $t['id'] ?>)">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <?php if ($t['category'] === 'income'): ?>
                                            <span class="text-emerald-600 text-xs bg-emerald-50 px-2 py-0.5 rounded-full">
                                                <i class="fas fa-arrow-down mr-1"></i>In
                                            </span>
                                        <?php else: ?>
                                            <span class="text-red-600 text-xs bg-red-50 px-2 py-0.5 rounded-full">
                                                <i class="fas fa-arrow-up mr-1"></i>Out
                                            </span>
                                        <?php endif; ?>
                                        <span class="text-xs text-neutral-400">
                                            <?= $t['formatted_date'] ?>
                                        </span>
                                    </div>
                                    <p class="text-sm text-neutral-700 truncate">
                                        <?= htmlspecialchars($t['description'] ?: 'Tanpa keterangan') ?>
                                    </p>
                                </div>
                                <div class="text-right ml-3 flex-shrink-0">
                                    <p class="font-semibold <?= $t['category'] === 'income' ? 'text-emerald-600' : 'text-red-600' ?>">
                                        <?= $t['category'] === 'income' ? '+' : '-' ?>
                                        Rp <?= number_format($t['amount'], 0, ',', '.') ?>
                                    </p>
                                    <span class="text-xs text-neutral-400">
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- ==================== MODAL TAMBAH ==================== -->
    <div id="addModal" class="fixed inset-0 z-50 hidden">
        <div class="modal-overlay absolute inset-0" onclick="closeAddModal()"></div>
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-2xl modal-content max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white border-b border-neutral-100 px-4 py-3 flex justify-between items-center">
                <h3 class="font-bold text-neutral-800">
                    <i class="fas fa-plus-circle mr-2"></i>New Transaction
                </h3>
                <button onclick="closeAddModal()" class="text-neutral-400 hover:text-neutral-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="addTransactionForm" class="p-4 space-y-4" novalidate>
                <input type="hidden" name="action" value="add">

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Choose category</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="category-option flex items-center justify-center gap-2 p-3 border-2 rounded-lg cursor-pointer transition active" data-value="income">
                            <input type="radio" name="category" value="income" checked class="hidden">
                            <i class="fas fa-arrow-down text-emerald-600"></i>
                            <span>Income</span>
                        </label>
                        <label class="category-option flex items-center justify-center gap-2 p-3 border-2 rounded-lg cursor-pointer transition" data-value="expense">
                            <input type="radio" name="category" value="expense" class="hidden">
                            <i class="fas fa-arrow-up text-red-600"></i>
                            <span>Expense</span>
                        </label>
                    </div>
                </div>

                <!-- Nominal -->
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Nominal</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-neutral-400">Rp</span>
                        <input type="text"
                            id="amountInput"
                            name="amount_display"
                            required
                            inputmode="numeric"
                            class="w-full pl-10 pr-4 py-3 bg-neutral-50 border border-neutral-200 rounded-lg focus:ring-2 focus:ring-neutral-400 focus:border-transparent outline-none transition text-lg"
                            placeholder="0"
                            autocomplete="off">
                        <input type="hidden" id="amountRaw" name="amount" value="">
                    </div>
                </div>

                <!-- Keterangan -->
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Description</label>
                    <input type="text"
                        name="description"
                        class="w-full px-4 py-3 bg-neutral-50 border border-neutral-200 rounded-lg focus:ring-2 focus:ring-neutral-400 focus:border-transparent outline-none transition"
                        placeholder="e.g: Salary, Lunch, etc.">
                </div>

                <!-- Tombol -->
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeAddModal()"
                        class="flex-1 px-4 py-3 border border-neutral-300 rounded-lg hover:bg-neutral-50 transition">
                        Cancel
                    </button>
                    <button type="submit" id="submitBtn"
                        class="flex-1 px-4 py-3 bg-neutral-800 hover:bg-neutral-700 text-white rounded-lg transition flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i>
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL DETAIL ==================== -->
    <div id="detailModal" class="fixed inset-0 z-50 hidden">
        <div class="modal-overlay absolute inset-0" onclick="closeDetailModal()"></div>
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-2xl modal-content max-h-[80vh] overflow-y-auto">
            <div class="sticky top-0 bg-white border-b border-neutral-100 px-4 py-3 flex justify-between items-center">
                <h3 class="font-bold text-neutral-800">
                    <i class="fas fa-info-circle mr-2"></i>Transaction Detail
                </h3>
                <button onclick="closeDetailModal()" class="text-neutral-400 hover:text-neutral-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="p-4 space-y-4" id="detailContent">
                <div class="text-center py-8">
                    <i class="fas fa-spinner fa-spin text-2xl text-neutral-400"></i>
                    <p class="text-neutral-400 text-sm mt-2">Loading...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== JAVASCRIPT ==================== -->
    <script>
        // ============================================
        // 1. UTILITY FUNCTIONS
        // ============================================

        function formatRupiah(number) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
        }

        // ============================================
        // 2. FORMAT ANGKA OTOMATIS (PALING SIMPEL)
        // ============================================

        document.addEventListener('DOMContentLoaded', function() {
            const amountInput = document.getElementById('amountInput');
            const amountRaw = document.getElementById('amountRaw');

            if (!amountInput) {
                console.warn('Nominal input not found!');
                return;
            }

            function formatWithDots(value) {
                let numbers = String(value).replace(/\D/g, '');

                if (numbers === '' || numbers === '0') {
                    return '';
                }

                let num = parseInt(numbers, 10);
                return new Intl.NumberFormat('id-ID').format(num);
            }

            function getRawNumber(value) {
                return String(value).replace(/\./g, '');
            }

            function syncAmountValue(value) {
                const raw = getRawNumber(value);
                amountInput.value = raw === '' ? '' : formatWithDots(raw);
                amountRaw.value = /^\d*$/.test(raw) ? raw : '';
            }

            amountInput.addEventListener('input', function() {
                const raw = getRawNumber(this.value);

                if (/^\d*$/.test(raw)) {
                    const formatted = formatWithDots(raw);
                    this.value = formatted;
                    amountRaw.value = raw;
                } else {
                    this.value = this.value.replace(/\D/g, '');
                    amountRaw.value = getRawNumber(this.value);
                }
            });

            amountInput.addEventListener('blur', function() {
                syncAmountValue(this.value);
            });

            amountInput.addEventListener('focus', function() {
                if (this.value !== '') {
                    this.select();
                }
            });

            amountInput.addEventListener('keydown', function(e) {
                const allowedKeys = [
                    'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                    'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
                    'Home', 'End'
                ];

                if (allowedKeys.includes(e.key)) {
                    return;
                }

                if (!/^\d$/.test(e.key)) {
                    e.preventDefault();
                }
            });

            window.formatWithDots = formatWithDots;
            window.getRawNumber = getRawNumber;
        });

        // ============================================
        // 3. MODAL TAMBAH
        // ============================================

        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                document.getElementById('amountInput').focus();
            }, 100);
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
            document.body.style.overflow = '';
            document.getElementById('addTransactionForm').reset();
            const amountInput = document.getElementById('amountInput');
            if (amountInput) {
                amountInput.value = '';
            }
            const amountRaw = document.getElementById('amountRaw');
            if (amountRaw) {
                amountRaw.value = '';
            }
            // Reset category visual
            document.querySelectorAll('.category-option').forEach(el => {
                el.classList.remove('active');
            });
            document.querySelector('.category-option[data-value="income"]').classList.add('active');
            // Reset submit button
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Save';
            submitBtn.classList.remove('btn-loading');
        }

        // Category selection
        document.querySelectorAll('.category-option').forEach(el => {
            el.addEventListener('click', function() {
                document.querySelectorAll('.category-option').forEach(opt => {
                    opt.classList.remove('active');
                });
                this.classList.add('active');
                this.querySelector('input[type="radio"]').checked = true;
            });
        });

        // ============================================
        // 4. SUBMIT FORM (CEGAH DOUBLE)
        // ============================================

        let isSubmitting = false;

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('addTransactionForm');

            if (!form) {
                console.warn('Form not found!');
                return;
            }

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                e.stopPropagation();

                if (isSubmitting) {
                    console.warn('Loading...');
                    return;
                }

                isSubmitting = true;

                const amountInput = document.getElementById('amountInput');
                const amountRawEl = document.getElementById('amountRaw');
                const rawAmount = amountRawEl ? amountRawEl.value : '';

                if (rawAmount === '' || rawAmount === '0') {
                    amountInput.focus();
                    amountInput.select();
                    isSubmitting = false;
                    return;
                }

                const formData = new FormData(this);
                formData.set('amount', rawAmount);

                const submitBtn = document.getElementById('submitBtn');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                submitBtn.classList.add('btn-loading');

                try {
                    const response = await fetch('api/add_transaction.php', {
                        method: 'POST',
                        cache: 'no-store',
                        headers: {
                            'Accept': 'application/json'
                        },
                        body: formData
                    });
                    const result = await response.json();

                    if (result.success) {
                        await refreshDashboard();
                        closeAddModal();
                    } else {
                        console.log("ERR")
                    }
                } catch (error) {
                    console.log("ERR:SERV")
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-save"></i> Save';
                    submitBtn.classList.remove('btn-loading');
                    isSubmitting = false;
                }
            });
        });

        // ============================================
        // 5. MODAL DETAIL
        // ============================================

        async function openDetailModal(transactionId) {
            document.getElementById('detailModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            const content = document.getElementById('detailContent');
            content.innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-spinner fa-spin text-2xl text-neutral-400"></i>
                <p class="text-neutral-400 text-sm mt-2">Memuat...</p>
            </div>
        `;

            try {
                const response = await fetch(`api/get_detail.php?id=${transactionId}`);
                const data = await response.json();

                if (data.success) {
                    const t = data.data;
                    const isIncome = t.category === 'income';
                    content.innerHTML = `
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="px-3 py-1 rounded-full text-sm font-medium ${isIncome ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600'}">
                                <i class="fas ${isIncome ? 'fa-arrow-down' : 'fa-arrow-up'} mr-1"></i>
                                ${isIncome ? 'In' : 'Out'}
                            </span>
                            <span class="text-sm text-neutral-400">
                                <i class="far fa-calendar mr-1"></i>
                                ${t.formatted_date}
                            </span>
                        </div>
                        
                        <div class="bg-neutral-50 rounded-xl p-4 text-center">
                            <p class="text-xs text-neutral-500 mb-1">Nominal</p>
                            <p class="text-2xl font-bold ${isIncome ? 'text-emerald-600' : 'text-red-600'}">
                                ${isIncome ? '+' : '-'} ${formatRupiah(t.amount)}
                            </p>
                        </div>
                        
                        <div class="bg-neutral-50 rounded-xl p-4">
                            <p class="text-xs text-neutral-500 mb-1">Keterangan</p>
                            <p class="text-neutral-800">${t.description || 'Nothing description.'}</p>
                        </div>
                        
                        <div class="text-center text-xs text-neutral-400">
                            ID Transaksi: #${t.id}
                        </div>
                    </div>
                `;
                } else {
                    content.innerHTML = `
                    <div class="text-center py-8 text-red-500">
                        <i class="fas fa-exclamation-circle text-2xl block mb-2"></i>
                        ${data.message || 'Failed load detail'}
                    </div>
                `;
                }
            } catch (error) {
                content.innerHTML = `
                <div class="text-center py-8 text-red-500">
                    <i class="fas fa-exclamation-circle text-2xl block mb-2"></i>
                    Something went wrong: ${error.message}
                </div>
            `;
            }
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // ============================================
        // 6. REFRESH DASHBOARD
        // ============================================

        async function refreshDashboard() {
            try {
                const response = await fetch('api/get_dashboard_data.php');
                const data = await response.json();

                if (data.success) {
                    document.getElementById('balance').textContent = formatRupiah(data.balance);
                    document.getElementById('totalIncome').textContent = formatRupiah(data.total_income);
                    document.getElementById('totalExpense').textContent = formatRupiah(data.total_expense);
                    await refreshTransactions();
                }
            } catch (error) {
                console.error('Error refreshing dashboard:', error);
            }
        }

        async function refreshTransactions() {
            try {
                const response = await fetch('api/get_transactions.php');
                const data = await response.json();

                const list = document.getElementById('transactionList');

                if (data.success && data.data.length > 0) {
                    list.innerHTML = data.data.map(t => `
                    <div class="px-4 py-3 hover:bg-neutral-50 transition cursor-pointer" 
                         onclick="openDetailModal(${t.id})">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="${t.category === 'income' ? 'text-emerald-600 bg-emerald-50' : 'text-red-600 bg-red-50'} text-xs px-2 py-0.5 rounded-full">
                                        <i class="fas ${t.category === 'income' ? 'fa-arrow-down' : 'fa-arrow-up'} mr-1"></i>
                                        ${t.category === 'income' ? 'Income' : 'Expense'}
                                    </span>
                                    <span class="text-xs text-neutral-400">${t.formatted_date}</span>
                                </div>
                                <p class="text-sm text-neutral-700 truncate">${t.description || 'Without description'}</p>
                            </div>
                            <div class="text-right ml-3 flex-shrink-0">
                                <p class="font-semibold ${t.category === 'income' ? 'text-emerald-600' : 'text-red-600'}">
                                    ${t.category === 'income' ? '+' : '-'} ${formatRupiah(t.amount)}
                                </p>
                                <span class="text-xs text-neutral-400">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                `).join('');
                } else {
                    list.innerHTML = `
                    <div class="px-4 py-8 text-center text-neutral-400 text-sm">
                        <i class="fas fa-inbox text-3xl block mb-2"></i>
                        Transaction not yet.
                    </div>
                `;
                }
            } catch (error) {
                console.error('Error refreshing transactions:', error);
            }
        }

        // ============================================
        // 7. CLOSE MODAL DENGAN ESC
        // ============================================

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAddModal();
                closeDetailModal();
            }
        });

        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function() {
                closeAddModal();
                closeDetailModal();
            });
        });
    </script>
    <script>
        (function(){
            const splash = document.getElementById('app-splash');
            if (!splash) return;
            window.addEventListener('load', () => {
                setTimeout(() => {
                    splash.style.opacity = '0';
                    splash.style.pointerEvents = 'none';
                    setTimeout(() => splash.remove(), 450);
                }, 600);
            });
        })();
    </script>
    <script src="./pwa-init.js"></script>
</body>

</html>