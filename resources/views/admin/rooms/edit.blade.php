@extends('layouts.admin')

@section('title', 'Edit Kamar')
@section('page_title', 'Edit Kamar')
@section('page_subtitle', 'Perbarui data kamar ' . ($room->name ?? $room->room_number) . '.')

@section('styles')
    <style>
        .form-card {
            max-width: 760px;
        }

        .admin-form {
            padding: 4px 20px 22px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 13.5px;
            font-family: inherit;
            color: #1e293b;
            background: #ffffff;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .1);
        }

        .form-group textarea {
            resize: vertical;
        }

        .form-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-secondary,
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-primary {
            background: #16a34a;
            color: #ffffff;
        }

        .btn-secondary:hover { background: #cbd5e1; }
        .btn-primary:hover { background: #15803d; }
    </style>
@endsection

@section('content')
    <div class="card form-card">
        <div class="card-head">
            <div>
                <h3>Form Edit Kamar</h3>
                <p>Perbarui informasi kamar</p>
            </div>
        </div>

        <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" class="admin-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="room_number">Nomor Kamar</label>
                <input
                    type="text"
                    id="room_number"
                    name="room_number"
                    value="{{ old('room_number', $room->room_number) }}"
                    required
                >
                @error('room_number')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="name">Nama Kamar</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $room->name) }}"
                >
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">Harga</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    value="{{ old('price', $room->price) }}"
                >
                @error('price')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="available" @selected(old('status', $room->status) === 'available')>Tersedia</option>
                    <option value="occupied" @selected(old('status', $room->status) === 'occupied')>Terisi</option>
                    <option value="maintenance" @selected(old('status', $room->status) === 'maintenance')>Maintenance</option>
                </select>
                @error('status')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                >{{ old('description', $room->description) }}</textarea>
                @error('description')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="facilities">Fasilitas</label>
                <textarea
                    id="facilities"
                    name="facilities"
                    rows="3"
                >{{ old('facilities', $room->facilities) }}</textarea>
                @error('facilities')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.rooms.index') }}" class="btn-secondary">Kembali</a>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
