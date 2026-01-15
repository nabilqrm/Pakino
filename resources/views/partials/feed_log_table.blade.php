@if ($recentFeeds->isEmpty())
    <p class="text-muted">Belum ada data log.</p>
@else
<table class="table table-sm">
    <thead>
        <tr>
            <th>Perangkat</th>
            <th>Jumlah</th>
            <th>Status</th>
            <th>Waktu</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($recentFeeds as $log)
            <tr>
                <td>{{ $log->device->name ?? 'Tidak diketahui' }}</td>
                <td>{{ $log->amount }} gram</td>
                <td>
                    @if ($log->status === 'success')
                        <span class="text-success">✅ Berhasil</span>
                    @else
                        <span class="text-danger">❌ Gagal</span>
                    @endif
                </td>
                <td>{{ $log->created_at->format('d M Y H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endif
