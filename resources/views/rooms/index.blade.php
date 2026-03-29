<!DOCTYPE html>
<html>
<head>
    <title>Meet-Up Manager</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        table, th, td { border: 1px solid #999; }
        th, td { padding: 8px 12px; text-align: left; }
        h1, h2 { color: #333; }
        .success { color: green; margin-bottom: 10px; }
        .error { color: red; margin-bottom: 10px; }
        form input, form select, form button { padding: 6px; margin: 5px 0; }
    </style>
</head>
<body>

<h1>Salles disponibles</h1>
<ul>
    @foreach($rooms as $room)
        <li>{{ $room->name }}</li>
    @endforeach
</ul>

<h2>Réserver une salle</h2>

@if ($errors->any())
    <div class="error">{{ $errors->first() }}</div>
@endif

@if (session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<form method="POST" action="/reserve">
    @csrf
    <input type="text" name="name" placeholder="Votre nom" required><br>
    <select name="room_id" required>
        @foreach($rooms as $room)
            <option value="{{ $room->id }}">{{ $room->name }}</option>
        @endforeach
    </select><br>
    <input type="date" name="date" required><br>
    <input type="time" name="start_time" required><br>
    <input type="time" name="end_time" required><br>
    <button type="submit">Réserver</button>
</form>

<h2>Réservations existantes</h2>

<table>
    <tr>
        <th>Nom</th>
        <th>Salle</th>
        <th>Date</th>
        <th>Heure début</th>
        <th>Heure fin</th>
    </tr>
    @foreach($reservations as $reservation)
        <tr>
            <td>{{ $reservation->name }}</td>
            <td>{{ $reservation->room->name }}</td>
            <td>{{ $reservation->date }}</td>
            <td>{{ $reservation->start_time }}</td>
            <td>{{ $reservation->end_time }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>