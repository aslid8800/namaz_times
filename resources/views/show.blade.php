<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ВАҚТИ НАМОЗ</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/view_style.css') }}">
</head>
<body>
    <div class="container">
        <!-- Текущее время -->
        <div class="time">
            <h2>{{ now()->format('H:i') }}</h2> 
        </div>

        <!-- Дата -->
        <div class="date">
            <h2>{{ $tajikDate }}</h2>

        </div>

        <!-- Время намаза -->
        <div class="time-namaz">
            @foreach ($namazTimes as $namaz)
                <div class="namaz-row {{ $activeNamaz === $namaz->name ? 'active' : '' }}">
                    <div class="label">{{ $namaz->name }}</div>
                    <div class="divider"></div>
                    <div class="value">{{ \Carbon\Carbon::parse($namaz->time)->format('H:i') }}</div>
                </div>
            @endforeach
        </div>

        <!-- Город и мечеть -->
        <div class="city">
            <h2>Душанбе</h2>
        </div>
        <div class="masjid">
            <p>Масҷид: Мир Сайид Алии Ҳамадони</p>
        </div>
    </div>

    <script>
    setInterval(() => {
        location.reload();
    }, 60000); // обновление каждую минуту
</script>


</body>
</html>
