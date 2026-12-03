<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr><th>No.</th><th>Jenjang Pendidikan</th><th>Nama Sekolah / Institusi</th><th>Tahun</th></tr>
        </thead>
        <tbody>
            @forelse ($pendidikan as $edu)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $edu->jenjang }}</td>
                    <td>{{ $edu->nama_institusi }}</td>
                    <td>{{ $edu->tahun ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Data pendidikan belum tersedia.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>