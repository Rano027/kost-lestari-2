@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('page_title', 'Profil Admin')
@section('page_subtitle', 'Kelola nama, email, foto profil, dan password akun admin Anda.')

@section('styles')
    <style>
        .profile-grid {
            display: grid;
            grid-template-columns: 320px minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        .profile-summary {
            padding: 28px 22px;
            text-align: center;
        }

        .profile-photo-large {
            width: 116px;
            height: 116px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #f1f5f9;
            border: 4px solid #dcfce7;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(15, 23, 42, .08);
        }

        .profile-photo-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .profile-summary h3 {
            margin: 0;
            font-size: 18px;
            color: #0f172a;
        }

        .profile-summary p {
            margin: 4px 0 0;
            font-size: 13px;
            color: #64748b;
            word-break: break-word;
        }

        .profile-role {
            display: inline-flex;
            margin-top: 12px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .profile-forms {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .profile-card-body {
            padding: 2px 20px 22px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13.5px;
            color: #1e293b;
            background: #ffffff;
            outline: none;
            transition: .18s;
        }

        .form-control:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .14);
        }

        .form-hint {
            margin-top: 6px;
            font-size: 11.5px;
            color: #94a3b8;
        }

        .form-error {
            margin-top: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #dc2626;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 18px;
        }

        .btn-save {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            border: none;
            border-radius: 9px;
            background: #16a34a;
            color: #ffffff;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(22, 163, 74, .22);
            transition: .18s;
        }

        .btn-save:hover {
            background: #15803d;
            transform: translateY(-1px);
        }

        .password-note {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin: 0 20px 16px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 12px;
            line-height: 1.5;
        }

        @media (max-width: 950px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <div class="profile-grid">

        {{-- Ringkasan profil --}}
        <div class="card profile-summary">
            <div class="profile-photo-large">
                <img
                    src="{{ $user->profilePhotoUrl() }}"
                    alt="Foto profil {{ $user->name }}"
                    data-profile-photo
                >
            </div>

            <h3>{{ $user->name }}</h3>
            <p>{{ $user->email }}</p>
            <span class="profile-role">{{ ucfirst($user->role ?? 'admin') }}</span>
        </div>

        <div class="profile-forms">

            {{-- Form info profil & foto --}}
            <div class="card">
                <div class="card-head">
                    <div>
                        <h3>Informasi Profil</h3>
                        <p>Ubah nama, email, dan foto profil akun admin.</p>
                    </div>
                </div>

                <form
                    action="{{ route('admin.profile.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="profile-card-body"
                >
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nama</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $user->name) }}"
                                required
                                autocomplete="name"
                            >
                            @error('name')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email', $user->email) }}"
                                required
                                autocomplete="username"
                            >
                            @error('email')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="profile_photo">Foto Profil</label>
                        <input
                            type="file"
                            id="profile_photo"
                            name="profile_photo"
                            class="form-control"
                            accept="image/jpeg,image/png,image/webp"
                            onchange="previewProfilePhoto(this)"
                        >
                        <div class="form-hint">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB. Biarkan kosong jika tidak ingin mengganti foto.
                        </div>
                        @error('profile_photo')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">Simpan Perubahan</button>
                    </div>
                </form>
            </div>

            {{-- Form ubah password --}}
            <div class="card">
                <div class="card-head">
                    <div>
                        <h3>Ubah Password</h3>
                        <p>Masukkan password saat ini sebelum membuat password baru.</p>
                    </div>
                </div>

                <div class="password-note">
                    <span>&#128274;</span>
                    <span>Demi keamanan, Anda wajib memasukkan password sebelumnya untuk mengubah password.</span>
                </div>

                <form
                    action="{{ route('admin.profile.password') }}"
                    method="POST"
                    class="profile-card-body"
                >
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="current_password">Password Saat Ini</label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="form-control"
                            required
                            autocomplete="current-password"
                        >
                        @error('current_password')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password Baru</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                required
                                autocomplete="new-password"
                            >
                            <div class="form-hint">Minimal 8 karakter.</div>
                            @error('password')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                required
                                autocomplete="new-password"
                            >
                            @error('password_confirmation')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">Ubah Password</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function previewProfilePhoto(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                document.querySelectorAll('[data-profile-photo]').forEach(function (img) {
                    img.src = event.target.result;
                });
            };

            reader.readAsDataURL(input.files[0]);
        }
    </script>
@endsection
