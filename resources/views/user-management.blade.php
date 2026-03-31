<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <style>
    body {
        text-align: center;
        font-family: Arial, sans-serif;
        background-color: #e3d9ddff; /* ungu muda background */
    }

    table {
        margin: auto;
        border-collapse: collapse;
        width: 70%;
        background-color: white;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    th {
        background-color: #b02956ff; /* ungu tua */
        color: white;
        padding: 12px;
    }

    td {
        padding: 10px;
    }

    tr:nth-child(even) {
        background-color: #ece9e9ff; /* ungu pastel */
    }

    tr:hover {
        background-color: #e9d5ff; /* efek hover */
    }
</style>
</head>
<body>

    @extends('layouts.app')


@section('content')
    <h1 >User Management</h1>
    <p>ini adalah halaman user management</p>


    <table border="1" cellpadding="10" style="margin: 0 auto;">
        <tr style="background-color: #0000ff;">
            <th>ID</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Kelas</th>
        </tr>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->npm }}</td>
                <td>{{ $user->nama_kelas }}</td>
            </tr>
        @endforeach
    </table>
@endsection

</body>
</html>
