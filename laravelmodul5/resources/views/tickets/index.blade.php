<!DOCTYPE html>
<html>
<head>
    <title>Tabel Tiket Wisata</title>
</head>
<body>
    <h1>Daftar Tiket Yang Tersedia</h1>
    <hr>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID Tiket</th>
                <th>Destinasi Wisata</th>
                <th>Tipe Tiket</th>
                <th>Harga</th>
                <th>Berlaku Sampai</th>
            </tr>
        </thead>
        <tbody>
            {{-- Melakukan Looping data tiket dari Controller --}}
            @foreach($tickets as $ticket)
            <tr>
                <td>{{ $ticket->id }}</td>
                <td>{{ $ticket->destination->name }}</td> 
                <td>{{ $ticket->type }}</td>
                <td>Rp{{ number_format($ticket->price, 0, ',', '.') }}</td>
                <td>{{ \Carbon\Carbon::parse($ticket->valid_until)->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>