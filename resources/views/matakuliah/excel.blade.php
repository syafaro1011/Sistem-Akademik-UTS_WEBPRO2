<table border="1">
    <tr>
        <th>ID</th>
        <th>Matakuliah</th>
        <th>SKS</th>
        <th>Jurusan</th>
    </tr>

    @foreach ($matakuliah as $item)
    <tr>
        <td>{{ $item->id }}</td>
        <td>{{ $item->nama_matakuliah }}</td>
        <td>{{ $item->sks }}</td>
        <td>{{ $item->jurusan->nama_jurusan ?? '-' }}</td>
    </tr>
    @endforeach
</table>