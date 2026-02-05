<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Financial Asset Management Software">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Investor Certificate</title>
    @vite('resources/js/app.js')
</head>

<body>
    <table class="text-nowrap">
        <thead>
            <tr>
                @foreach (array_keys($investors) as $header)
                <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($investors as $investor)
            <tr>
                @foreach ($investor as $value)
                <td>{{ $value }}</td>
                @endforeach                
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>            