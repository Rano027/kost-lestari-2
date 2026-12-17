
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard Penghuni
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">
                    Halo, {{ $user->name }}!
                </h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1">
                    Selamat datang di dashboard penghuni Lestari Kost.
                </p>
            </div>

            @if (!$tenant)
                <div class="bg-blue-50 border border-blue-200 text-blue-700 p-5 rounded-lg">
                    Akun Anda belum terhubung dengan data penghuni.
                    Silakan hubungi admin kost.
                </div>
            @else

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                        <p class="text-sm text-gray-500">Status Hunian</p>
                        <h3 class="text-2xl font-bold mt-2 text-gray-800 dark:text-white">
                            {{ ucfirst($tenant->status) }}
                        </h3>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                        <p class="text-sm text-gray-500">Kamar</p>
                        <h3 class="text-2xl font-bold mt-2 text-gray-800 dark:text-white">
                            {{ $tenant->room->name ?? 'Belum tersedia' }}
                        </h3>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                        <p class="text-sm text-gray-500">Mulai Sewa</p>
                        <h3 class="text-xl font-bold mt-2 text-gray-800 dark:text-white">
                            {{ $tenant->move_in_date
                                ? \Carbon\Carbon::parse($tenant->move_in_date)->format('d M Y')
                                : '-' }}
                        </h3>
                    </div>

                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-5">
                        Informasi Penghuni
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <p><strong>Nama:</strong> {{ $tenant->name }}</p>
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>Telepon:</strong> {{ $tenant->phone }}</p>
                        <p>
                            <strong>Akhir Sewa:</strong>
                            {{ $tenant->move_out_date
                                ? \Carbon\Carbon::parse($tenant->move_out_date)->format('d M Y')
                                : '-' }}
                        </p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                        Riwayat Booking
                    </h3>

                    @if ($tenant->booking)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="text-gray-500 border-b">
                                    <tr>
                                        <th class="py-3">Kode Booking</th>
                                        <th class="py-3">Tanggal Masuk</th>
                                        <th class="py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="py-3">
                                            {{ $tenant->booking->booking_code ?? '-' }}
                                        </td>
                                        <td class="py-3">
                                            {{ $tenant->booking->move_in_date ?? '-' }}
                                        </td>
                                        <td class="py-3">
                                            {{ ucfirst($tenant->booking->status) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">Belum ada riwayat booking.</p>
                    @endif
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                        Riwayat Pembayaran
                    </h3>

                    @if ($tenant->payments->isEmpty())
                        <p class="text-gray-500">
                            Belum ada riwayat pembayaran.
                        </p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="text-gray-500 border-b">
                                    <tr>
                                        <th class="py-3">Tanggal</th>
                                        <th class="py-3">Jumlah</th>
                                        <th class="py-3">Jatuh Tempo</th>
                                        <th class="py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tenant->payments as $payment)
                                        <tr class="border-b dark:border-gray-700">
                                            <td class="py-3">
                                                {{ $payment->payment_date ?? '-' }}
                                            </td>
                                            <td class="py-3">
                                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                            </td>
                                            <td class="py-3">
                                                {{ $payment->due_date ?? '-' }}
                                            </td>
                                            <td class="py-3">
                                                {{ ucfirst($payment->status) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            @endif
        </div>
    </div>
</x-app-layout>
