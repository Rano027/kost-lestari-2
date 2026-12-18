<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking Kamar - Lestari Kost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: min(850px, 92%);
            margin: auto;
        }

        .navbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
        }

        .nav-content {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: #1e3a5f;
        }

        .logo span {
            color: #4f7cac;
        }

        .back-link {
            color: #475569;
            font-weight: 600;
        }

        .booking-section {
            padding: 60px 0;
        }

        .booking-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
        }

        .title {
            font-size: 32px;
            color: #172033;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .room-info {
            background: #f1f5f9;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .room-info strong {
            color: #1e3a5f;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 15px;
            font-family: inherit;
            outline: none;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #4f7cac;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .submit-button {
            width: 100%;
            border: none;
            background: #1e3a5f;
            color: white;
            padding: 15px;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
        }

        .submit-button:hover {
            background: #294f79;
        }

        .payment-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .bank-account {
            margin-top: 10px;
            padding: 12px 14px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            color: #1e3a5f;
            font-size: 14px;
        }

        .bank-account strong {
            letter-spacing: 0.5px;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 1000;
        }

        .modal-overlay.show {
            display: flex;
        }

        .validation-modal {
            width: min(480px, 100%);
            background: white;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
            max-height: 90vh;
            overflow-y: auto;
        }

        .validation-modal h2 {
            font-size: 22px;
            color: #172033;
            margin-bottom: 8px;
        }

        .validation-modal .modal-subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .modal-summary {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 6px 16px;
            margin-bottom: 16px;
        }

        .modal-row {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 9px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
        }

        .modal-row:last-child {
            border-bottom: none;
        }

        .modal-row .modal-label {
            color: #64748b;
        }

        .modal-row .modal-value {
            font-weight: 700;
            color: #1e293b;
            text-align: right;
        }

        .modal-upload {
            margin-bottom: 16px;
        }

        .modal-upload .upload-hint {
            color: #64748b;
            font-size: 13px;
            line-height: 1.45;
            margin-bottom: 8px;
        }

        .modal-upload input[type="file"] {
            padding: 10px;
            font-size: 13px;
            background: #f8fafc;
        }

        .proof-preview-wrap {
            display: none;
            margin-top: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 8px;
            background: #f8fafc;
        }

        .proof-preview-wrap img {
            display: block;
            width: 100%;
            max-height: 180px;
            object-fit: contain;
            border-radius: 6px;
        }

        .cash-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a5f;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
            line-height: 1.55;
            margin-bottom: 16px;
        }

        .wa-confirm-section {
            margin-bottom: 16px;
        }

        .wa-confirm-section > label {
            margin-bottom: 6px;
        }

        .wa-template-box {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 12px;
            line-height: 1.55;
            color: #334155;
            white-space: pre-line;
            margin-bottom: 10px;
            max-height: 150px;
            overflow-y: auto;
        }

        .wa-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 11px 14px;
            background: #16a34a;
            color: white;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 12px;
            transition: 0.2s;
        }

        .wa-button:hover {
            background: #15803d;
        }

        .wa-check-label {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-weight: 500;
            font-size: 13px;
            line-height: 1.45;
            color: #334155;
            margin-bottom: 0;
            cursor: pointer;
        }

        .wa-check-label input[type="checkbox"] {
            width: 17px;
            height: 17px;
            padding: 0;
            margin: 1px 0 0;
            flex-shrink: 0;
            accent-color: #1e3a5f;
            cursor: pointer;
        }

        .modal-warning {
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #92400e;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
            line-height: 1.55;
            margin-bottom: 18px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
        }

        .modal-actions button {
            flex: 1;
            padding: 12px 14px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        .modal-cancel {
            background: white;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .modal-cancel:hover {
            background: #f8fafc;
        }

        .modal-confirm {
            background: #1e3a5f;
            color: white;
            border: 1px solid #1e3a5f;
        }

        .modal-confirm:hover {
            background: #294f79;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container nav-content">

            <a href="{{ route('home') }}" class="logo">
                Lestari<span>Kost</span>
            </a>

            <a href="{{ route('rooms.show', $room) }}" class="back-link">
                ← Kembali
            </a>

        </div>
    </nav>


    <section class="booking-section">

        <div class="container">

            <div class="booking-card">

                <h1 class="title">
                    Ajukan Booking
                </h1>

                <p class="subtitle">
                    Isi data berikut untuk mengajukan booking kamar.
                </p>


                <div class="room-info">

                    <strong>
                        {{ $room->name ?? 'Kamar ' . $room->room_number }}
                    </strong>

                    @if ($room->price)
                        <br>
                        Rp {{ number_format($room->price, 0, ',', '.') }}
                        / bulan
                    @endif

                </div>


                @if ($errors->any())
                    <div class="error" style="margin-bottom: 20px;">
                        Terdapat kesalahan pada data yang kamu masukkan.
                    </div>
                @endif


                <form
                    id="booking-form"
                    action="{{ route('bookings.store', $room) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf


                    <div class="form-group">

                        <label for="name">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >

                        @error('name')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="phone">
                            Nomor WhatsApp
                        </label>

                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Contoh: 081234567890"
                            required
                        >

                        @error('phone')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="move_in_date">
                            Tanggal Masuk
                        </label>

                        <input
                            type="date"
                            id="move_in_date"
                            name="move_in_date"
                            value="{{ old('move_in_date') }}"
                            required
                        >

                        @error('move_in_date')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="duration">
                            Durasi Tinggal
                        </label>

                        <select
                            id="duration"
                            name="duration"
                            required
                        >

                            <option value="">
                                Pilih durasi
                            </option>

                            <option value="1">
                                1 Bulan
                            </option>

                            <option value="3">
                                3 Bulan
                            </option>

                            <option value="6">
                                6 Bulan
                            </option>

                            <option value="12">
                                12 Bulan
                            </option>

                        </select>

                        @error('duration')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="notes">
                            Catatan
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            placeholder="Catatan tambahan jika ada"
                        >{{ old('notes') }}</textarea>

                        @error('notes')
                            <div class="error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="payment-section">

                        <input
                            type="hidden"
                            id="payment_amount"
                            name="payment_amount"
                            value="{{ old('payment_amount') }}"
                        >

                        @error('payment_amount')
                            <div class="error" style="margin-bottom: 15px;">
                                {{ $message }}
                            </div>
                        @enderror


                        <div class="form-group">

                            <label for="payment_method">
                                Metode Pembayaran
                            </label>

                            <select
                                id="payment_method"
                                name="payment_method"
                                required
                            >
                                <option value="">
                                    Pilih metode pembayaran
                                </option>

                                <option
                                    value="gopay"
                                    {{ old('payment_method') === 'gopay' ? 'selected' : '' }}
                                >
                                    GoPay - 082321044595
                                </option>

                                <option
                                    value="dana"
                                    {{ old('payment_method') === 'dana' ? 'selected' : '' }}
                                >
                                    DANA - 082321044595
                                </option>

                                <option
                                    value="bank"
                                    {{ old('payment_method') === 'bank' ? 'selected' : '' }}
                                >
                                    Transfer Bank
                                </option>

                                <option
                                    value="tunai"
                                    {{ old('payment_method') === 'tunai' ? 'selected' : '' }}
                                >
                                    Tunai
                                </option>
                            </select>

                            @error('payment_method')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div
                            class="form-group"
                            id="bank-group"
                            style="{{ old('payment_method') === 'bank' ? '' : 'display: none;' }}"
                        >

                            <label for="payment_bank">
                                Pilih Bank
                            </label>

                            <select
                                id="payment_bank"
                                name="payment_bank"
                                {{ old('payment_method') === 'bank' ? 'required' : '' }}
                            >
                                <option value="">
                                    Pilih bank
                                </option>

                                <option
                                    value="mandiri"
                                    {{ old('payment_bank') === 'mandiri' ? 'selected' : '' }}
                                >
                                    Mandiri - 13400138324731
                                </option>

                                <option
                                    value="bca"
                                    {{ old('payment_bank') === 'bca' ? 'selected' : '' }}
                                >
                                    BCA - 137324673274
                                </option>

                                <option
                                    value="bri"
                                    {{ old('payment_bank') === 'bri' ? 'selected' : '' }}
                                >
                                    BRI - 73612376133
                                </option>
                            </select>

                            <div
                                class="bank-account"
                                id="bank-account-info"
                                style="display: none;"
                            >
                                No. Rekening:
                                <strong id="bank-account-number"></strong>
                            </div>

                            @error('payment_bank')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    @error('payment_proof')
                        <div class="error" style="margin-top: 15px;">
                            {{ $message }}
                        </div>
                    @enderror


                    <button
                        type="submit"
                        class="submit-button"
                    >
                        Ajukan Booking
                    </button>

                </form>

            </div>

        </div>

    </section>

    <div
        class="modal-overlay"
        id="validation-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="validation-modal-title"
    >
        <div class="validation-modal">

            <h2 id="validation-modal-title">
                Validasi Booking
            </h2>

            <p class="modal-subtitle">
                Periksa kembali data booking dan pembayaran kamu sebelum diajukan.
            </p>

            <div class="modal-summary">
                <div class="modal-row">
                    <span class="modal-label">Nama Lengkap</span>
                    <span class="modal-value" id="modal-name">-</span>
                </div>

                <div class="modal-row">
                    <span class="modal-label">Nomor WhatsApp</span>
                    <span class="modal-value" id="modal-phone">-</span>
                </div>

                <div class="modal-row">
                    <span class="modal-label">Kamar</span>
                    <span class="modal-value" id="modal-room">-</span>
                </div>

                <div class="modal-row">
                    <span class="modal-label">Tanggal Masuk</span>
                    <span class="modal-value" id="modal-move-in-date">-</span>
                </div>

                <div class="modal-row">
                    <span class="modal-label">Durasi Waktu Sewa</span>
                    <span class="modal-value" id="modal-duration">-</span>
                </div>

                <div class="modal-row">
                    <span class="modal-label">Nominal Pembayaran</span>
                    <span class="modal-value" id="modal-amount">-</span>
                </div>

                <div class="modal-row">
                    <span class="modal-label">Metode Pembayaran</span>
                    <span class="modal-value" id="modal-method">-</span>
                </div>

                <div class="modal-row" id="modal-bank-row" style="display: none;">
                    <span class="modal-label">No. Rekening</span>
                    <span class="modal-value" id="modal-bank-account">-</span>
                </div>
            </div>

            <div class="cash-info" id="cash-info" style="display: none;">
                Pembayaran <strong>Tunai</strong> tidak memerlukan bukti transfer.
                Cukup kirim pesan konfirmasi pembayaran tunai melalui WhatsApp.
            </div>

            <div class="form-group modal-upload" id="proof-section">
                <label for="payment_proof">
                    Tambahkan Bukti Pembayaran
                </label>

                <p class="upload-hint">
                    Wajib unggah foto bukti transfer (JPG, PNG, atau WEBP, maks. 2 MB), lalu kirim juga bukti transfer dan pesan konfirmasi melalui WhatsApp.
                </p>

                <input
                    type="file"
                    id="payment_proof"
                    name="payment_proof"
                    form="booking-form"
                    accept="image/jpeg,image/png,image/webp"
                >

                <div id="proof-error" class="error" style="display: none;"></div>

                <div class="proof-preview-wrap" id="proof-preview-wrap">
                    <img id="proof-preview" src="" alt="Pratinjau bukti pembayaran">
                </div>
            </div>

            <div class="wa-confirm-section">
                <label>
                    Konfirmasi via WhatsApp
                </label>

                <p class="upload-hint" id="wa-instruction"></p>

                <div class="wa-template-box" id="wa-template-preview"></div>

                <a
                    href="#"
                    target="_blank"
                    rel="noopener"
                    class="wa-button"
                    id="wa-link"
                >
                    Kirim Konfirmasi via WhatsApp
                </a>

                <label class="wa-check-label" for="wa-sent-check">
                    <input type="checkbox" id="wa-sent-check">
                    <span id="wa-check-text"></span>
                </label>

                <div id="wa-error" class="error" style="display: none;"></div>
            </div>

            <div class="modal-warning">
                <strong>Perhatian!</strong> Pastikan nominal pembayaran, durasi waktu sewa,
                dan metode pembayaran sudah benar. Setelah diajukan, booking akan menunggu
                konfirmasi admin.
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="modal-cancel"
                    id="modal-cancel"
                >
                    Periksa Kembali
                </button>

                <button
                    type="button"
                    class="modal-confirm"
                    id="modal-confirm"
                >
                    Ya, Ajukan Booking
                </button>
            </div>

        </div>
    </div>

    <script>
        (function () {
            const roomPrice = {{ (float) ($room->price ?? 0) }};
            const roomName = @json($room->name ?? 'Kamar '.$room->room_number);
            const whatsappNumber = '6282321044595';

            const bankAccounts = {
                mandiri: '13400138324731',
                bca: '137324673274',
                bri: '73612376133',
            };

            const bankNames = {
                mandiri: 'Mandiri',
                bca: 'BCA',
                bri: 'BRI',
            };

            const form = document.getElementById('booking-form');
            const durationSelect = document.getElementById('duration');
            const amountInput = document.getElementById('payment_amount');
            const methodSelect = document.getElementById('payment_method');
            const bankGroup = document.getElementById('bank-group');
            const bankSelect = document.getElementById('payment_bank');
            const bankAccountInfo = document.getElementById('bank-account-info');
            const bankAccountNumber = document.getElementById('bank-account-number');

            const modal = document.getElementById('validation-modal');
            const cancelButton = document.getElementById('modal-cancel');
            const confirmButton = document.getElementById('modal-confirm');
            const proofSection = document.getElementById('proof-section');
            const cashInfo = document.getElementById('cash-info');
            const proofInput = document.getElementById('payment_proof');
            const proofError = document.getElementById('proof-error');
            const proofPreviewWrap = document.getElementById('proof-preview-wrap');
            const proofPreview = document.getElementById('proof-preview');
            const waLink = document.getElementById('wa-link');
            const waTemplatePreview = document.getElementById('wa-template-preview');
            const waInstruction = document.getElementById('wa-instruction');
            const waSentCheck = document.getElementById('wa-sent-check');
            const waCheckText = document.getElementById('wa-check-text');
            const waError = document.getElementById('wa-error');

            const rupiah = new Intl.NumberFormat('id-ID');

            function formatRupiah(value) {
                return 'Rp ' + rupiah.format(value);
            }

            function updatePaymentSummary() {
                const months = parseInt(durationSelect.value, 10);

                if (!months) {
                    amountInput.value = '';
                    return;
                }

                amountInput.value = Math.round(roomPrice * months);
            }

            function updateBankInfo() {
                const isBank = methodSelect.value === 'bank';

                bankGroup.style.display = isBank ? 'block' : 'none';
                bankSelect.required = isBank;

                if (!isBank) {
                    bankSelect.value = '';
                }

                const accountNumber = isBank ? bankAccounts[bankSelect.value] : null;

                if (accountNumber) {
                    bankAccountNumber.textContent = accountNumber;
                    bankAccountInfo.style.display = 'block';
                } else {
                    bankAccountNumber.textContent = '';
                    bankAccountInfo.style.display = 'none';
                }
            }

            function getPaymentMethodText() {
                if (methodSelect.value === 'gopay') {
                    return 'GoPay - 082321044595';
                }

                if (methodSelect.value === 'dana') {
                    return 'DANA - 082321044595';
                }

                if (methodSelect.value === 'tunai') {
                    return 'Tunai';
                }

                if (methodSelect.value === 'bank') {
                    return 'Transfer Bank' + (bankNames[bankSelect.value] ? ' (' + bankNames[bankSelect.value] + ')' : '');
                }

                return '-';
            }

            function formatDate(dateValue) {
                if (!dateValue) {
                    return '-';
                }

                const parts = dateValue.split('-');

                if (parts.length !== 3) {
                    return dateValue;
                }

                return parts[2] + '/' + parts[1] + '/' + parts[0];
            }

            function buildWhatsAppMessage() {
                const months = parseInt(durationSelect.value, 10) || 0;
                const total = Math.round(roomPrice * months);
                const isBank = methodSelect.value === 'bank';
                const isTunai = methodSelect.value === 'tunai';
                const name = document.getElementById('name').value.trim() || '-';
                const phone = document.getElementById('phone').value.trim() || '-';
                const moveInDate = formatDate(document.getElementById('move_in_date').value);

                const lines = [
                    'Halo Pengelola Lestari Kost, saya ingin konfirmasi pembayaran untuk booking kamar saya.',
                    '',
                    'Nama: ' + name,
                    'No WhatsApp: ' + phone,
                    'Kamar: ' + roomName,
                    'Tanggal Masuk: ' + moveInDate,
                    'Durasi Waktu Sewa: ' + (months ? months + ' Bulan' : '-'),
                    'Nominal Pembayaran: ' + formatRupiah(total),
                    'Metode Pembayaran: ' + getPaymentMethodText(),
                ];

                if (isBank && bankSelect.value) {
                    lines.push('No. Rekening Tujuan: ' + bankAccounts[bankSelect.value] + ' (' + bankNames[bankSelect.value] + ')');
                }

                if (isTunai) {
                    lines.push(
                        '',
                        'Saya memilih pembayaran TUNAI dan akan melakukan pembayaran secara tunai. Mohon proses pengajuan booking saya. Terima kasih.'
                    );
                } else {
                    lines.push(
                        '',
                        'Saya sudah mengunggah bukti transfer pada form booking. Berikut saya kirimkan bukti transfer dan pesan konfirmasi pembayaran. Mohon periksa dan proses pengajuan booking saya. Terima kasih.'
                    );
                }

                return lines.join('\n');
            }

            function updateWhatsAppConfirmation() {
                const isTunai = methodSelect.value === 'tunai';
                const message = buildWhatsAppMessage();

                waTemplatePreview.textContent = message;
                waLink.href = 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(message);

                if (isTunai) {
                    waInstruction.textContent = 'Klik tombol WhatsApp, lalu kirim pesan template di atas. Pembayaran tunai tidak perlu unggah bukti transfer.';
                    waCheckText.textContent = 'Saya sudah mengirim pesan konfirmasi pembayaran tunai melalui WhatsApp.';
                } else {
                    waInstruction.textContent = 'Klik tombol WhatsApp, lampirkan foto bukti transfer pada chat, lalu kirim pesan template di atas.';
                    waCheckText.textContent = 'Saya sudah mengirim bukti transfer dan pesan konfirmasi pembayaran melalui WhatsApp.';
                }
            }

            function fillValidationModal() {
                const months = parseInt(durationSelect.value, 10) || 0;
                const total = Math.round(roomPrice * months);
                const isBank = methodSelect.value === 'bank';
                const isTunai = methodSelect.value === 'tunai';
                const accountNumber = isBank ? bankAccounts[bankSelect.value] : null;

                document.getElementById('modal-name').textContent = document.getElementById('name').value || '-';
                document.getElementById('modal-phone').textContent = document.getElementById('phone').value || '-';
                document.getElementById('modal-room').textContent = roomName;
                document.getElementById('modal-move-in-date').textContent = formatDate(document.getElementById('move_in_date').value);
                document.getElementById('modal-duration').textContent = months ? months + ' Bulan' : '-';
                document.getElementById('modal-amount').textContent = formatRupiah(total);
                document.getElementById('modal-method').textContent = getPaymentMethodText();

                const bankRow = document.getElementById('modal-bank-row');

                if (accountNumber) {
                    document.getElementById('modal-bank-account').textContent = accountNumber;
                    bankRow.style.display = 'flex';
                } else {
                    bankRow.style.display = 'none';
                }

                cashInfo.style.display = isTunai ? 'block' : 'none';
                proofSection.style.display = isTunai ? 'none' : 'block';
                proofInput.disabled = isTunai;

                if (isTunai) {
                    proofInput.value = '';
                    hideProofError();
                    updateProofPreview();
                }

                hideWaError();
                waSentCheck.checked = false;
                confirmButton.disabled = false;
                updateWhatsAppConfirmation();
            }

            function closeModal() {
                modal.classList.remove('show');
            }

            function showProofError(message) {
                proofError.textContent = message;
                proofError.style.display = 'block';
            }

            function hideProofError() {
                proofError.textContent = '';
                proofError.style.display = 'none';
            }

            function showWaError(message) {
                waError.textContent = message;
                waError.style.display = 'block';
            }

            function hideWaError() {
                waError.textContent = '';
                waError.style.display = 'none';
            }

            function updateProofPreview() {
                const file = proofInput.files[0];

                if (!file) {
                    proofPreviewWrap.style.display = 'none';
                    proofPreview.removeAttribute('src');
                    return;
                }

                proofPreview.src = URL.createObjectURL(file);
                proofPreviewWrap.style.display = 'block';
            }

            durationSelect.addEventListener('change', updatePaymentSummary);
            methodSelect.addEventListener('change', updateBankInfo);
            bankSelect.addEventListener('change', updateBankInfo);

            proofInput.addEventListener('change', function () {
                hideProofError();
                updateProofPreview();
            });

            waSentCheck.addEventListener('change', hideWaError);

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                fillValidationModal();
                modal.classList.add('show');
            });

            cancelButton.addEventListener('click', closeModal);

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            confirmButton.addEventListener('click', function () {
                const isTunai = methodSelect.value === 'tunai';

                if (!isTunai) {
                    const file = proofInput.files[0];

                    if (!file) {
                        showProofError('Bukti transfer wajib diunggah untuk pembayaran non-tunai.');
                        return;
                    }

                    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                        showProofError('Format bukti pembayaran harus JPG, PNG, atau WEBP.');
                        return;
                    }

                    if (file.size > 2 * 1024 * 1024) {
                        showProofError('Ukuran bukti pembayaran maksimal 2 MB.');
                        return;
                    }

                    hideProofError();
                }

                if (!waSentCheck.checked) {
                    showWaError(
                        isTunai
                            ? 'Centang konfirmasi bahwa Anda sudah mengirim pesan konfirmasi pembayaran tunai melalui WhatsApp.'
                            : 'Centang konfirmasi bahwa Anda sudah mengirim bukti transfer dan pesan konfirmasi melalui WhatsApp.'
                    );
                    return;
                }

                hideWaError();
                confirmButton.disabled = true;
                closeModal();
                form.submit();
            });

            updatePaymentSummary();
            updateBankInfo();
        })();
    </script>

</body>
</html>
