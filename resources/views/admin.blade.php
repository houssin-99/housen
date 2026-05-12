<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Frituur Momentum</title>
</head>
<body style="font-family: sans-serif; padding: 30px; max-width: 800px; margin: auto; background-color: #e3f2fd;">

    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1>⚙️ Beheerpaneel Frituren</h1>
        <a href="/" style="color: #007bff; text-decoration: none;">&larr; Terug naar de webshop</a>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif
    <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #ddd;">
        <h3>Nieuwe SnackBox aanbieden</h3>
        <form action="{{ route('box.store') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Naam van de box" required style="padding: 8px; margin-right: 10px;">
            <input type="number" name="price" step="0.01" placeholder="Prijs" required style="padding: 8px; width: 80px; margin-right: 10px;">
            
            <select name="frituur_id" required style="padding: 8px; margin-right: 10px;">
                @foreach($frituren as $frituur)
                    <option value="{{ $frituur->id }}">{{ $frituur->name }}</option>
                @endforeach
            </select>

            <button type="submit" style="background: #007bff; color: white; border: none; padding: 9px 15px; border-radius: 4px; cursor: pointer;">+ Voeg Toe</button>
        </form>
    </div>

    <h2>Overzicht & Bestellingen</h2>
    @foreach($boxes as $box)
        <div style="background: white; border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="margin: 0;">{{ $box->name }}</h3>
                <p style="margin: 5px 0;">€{{ $box->price }} | Frituur: {{ $box->frituur->name }}</p>
                
                @if($box->is_reserved)
                    <span style="background-color: #ffc107; padding: 3px 8px; border-radius: 4px; font-size: 14px;">⚠️ Gereserveerd (Bestelling klaarmaken!)</span>
                @else
                    <span style="background-color: #28a745; color: white; padding: 3px 8px; border-radius: 4px; font-size: 14px;">✅ Beschikbaar in webshop</span>
                @endif
            </div>
            
            <form action="{{ route('box.delete', $box->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" style="background: #dc3545; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer;" onclick="return confirm('Definitief verwijderen?')">Verwijder</button>
            </form>
        </div>
    @endforeach

</body>
</html>