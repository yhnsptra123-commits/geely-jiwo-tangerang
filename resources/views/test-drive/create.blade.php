
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Test Drive Geely</title>
</head>
<body>

    <h1>Form Test Drive Geely</h1>

    <h3>{{ $car->name }}</h3>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form action="{{ route('test-drive.store') }}" method="POST">
        @csrf

        <input type="text" name="name"
            placeholder="Nama Lengkap" required>

        <input type="text" name="phone"
            placeholder="Nomor Telepon" required>

        <input type="email" name="email"
            placeholder="Email" required>

        <input type="date" name="date" required>

        <button type="submit">Booking Test Drive</button>
    </form>

</body>
</html>
