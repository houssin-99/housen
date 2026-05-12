<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Frituur Momentum - Webshop</title>
</head>
<body style="font-family: sans-serif; padding: 30px; max-width: 800px; margin: auto; background-color: #f4f4f4;">

    <h1>🍟 Frituur Momentum</h1>
    <p>Red overgebleven snacks in Genk en ga voedselverspilling tegen!</p>

    <h2>Beschikbare Boxen</h2>
    @forelse($boxes as $box)
        <div style="background: white; border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="margin: 0;">{{ $box->name }}</h3>
                <p style="margin: 5px 0;">Frituur: {{ $box->frituur->name }} | <strong>€{{ $box->price }}</strong></p>
            </div>
            
            <form action="{{ route('box.reserve', $box->id) }}" method="POST">
                @csrf
                <button type="submit" style="background: #28a745; color: white; border: none; padding: 10px; border-radius: 4px; cursor: pointer;">Reserveer Nu</button>
            </form>
        </div>
    @empty
        <p>Helaas, alles is uitverkocht! Kom later terug.</p>
    @endforelse

    <br>
    <a href="/admin" style="font-size: 12px; color: gray;">Ben je een frituurbaas? Ga naar het beheerpaneel.</a>

</body>
</html>