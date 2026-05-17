<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid black;
        padding: 5px;
    }

    thead {
        display: table-header-group;
    }

    tr {
        page-break-inside: avoid;
    }
</style>

<table border="1" width="100%" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Vardas</th>
        <th>Pavardė</th>
        <th>Gimimo data</th>
        <th>Telefonas</th>
        <th>Adresas</th>
    </tr>

    @foreach($students as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->surname }}</td>
            <td>{{ $student->birthday }}</td>
            <td>{{ $student->phone }}</td>
            <td>{{ $student->address }}</td>
        </tr>
    @endforeach
</table>