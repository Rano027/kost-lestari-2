<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaduan - Lestari Kost</title>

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

        .back-link:hover {
            color: #1e3a5f;
        }

        .complaint-section {
            padding: 60px 0;
        }

        .complaint-card {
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

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 18px;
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
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: #1e293b;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #4f7cac;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .submit-button {
            background: #1e3a5f;
            color: white;
            border: none;
            padding: 13px 24px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #294f79;
        }

        @media (max-width: 800px) {
            .complaint-card {
                padding: 25px;
            }

            .title {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">
        <div class="container nav-content">
            <a href="{{ route('home') }}" class="logo">
                Lestari<span>Kost</span>
            </a>

            <a href="{{ route('home') }}" class="back-link">
                ← Kembali
            </a>
        </div>
    </nav>

    {{-- FORM PENGADUAN --}}
    <section class="complaint-section">
        <div class="container">
            <div class="complaint-card">

                <h1 class="title">Pengaduan</h1>

                <p class="subtitle">
                    Sampaikan keluhan Anda terkait kamar atau fasilitas Lestari Kost.
                </p>

                @if (session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="complaint-form" action="{{ route('complaints.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama Anda"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="phone">No WhatsApp</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Contoh: 081234567890"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="room_id">No Kamar</label>
                        <select id="room_id" name="room_id" required>
                            <option value="" disabled {{ old('room_id') ? '' : 'selected' }}>
                                Pilih kamar
                            </option>
                            @foreach ($rooms as $room)
                                <option
                                    value="{{ $room->id }}"
                                    {{ (string) old('room_id') === (string) $room->id ? 'selected' : '' }}
                                >
                                    {{ $room->room_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">Isi Keluhan</label>
                        <textarea
                            id="description"
                            name="description"
                            placeholder="Tuliskan keluhan Anda..."
                            required
                        >{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" id="complaint-submit" class="submit-button">
                        Kirim Pengaduan
                    </button>
                </form>

            </div>
        </div>
    </section>

    <script>
        document.getElementById('complaint-form').addEventListener('submit', function () {
            const button = document.getElementById('complaint-submit');

            button.disabled = true;
            button.textContent = 'Mengirim...';
        });
    </script>

</body>
</html>
