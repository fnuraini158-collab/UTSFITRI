<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Index</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 8px 12px;
        }
        .btn {
            padding: 4px 10px;
            font-size: 12px;
            border-radius: 4px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-edit {
            background: #3490dc;
            color: #fff;
        }
        .btn-delete {
            background: #e3342f;
            color: #fff;
        }
        .btn-delete:hover,
        .btn-edit:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <h1>Data</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>
                        {{-- Tombol Edit --}}
                        <a href="{{ route('items.edit', $item->id) }}" class="btn btn-edit">
                            Edit
                        </a>

                        {{-- Tombol Hapus --}}
                        <form action="{{ route('items.destroy', $item->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
