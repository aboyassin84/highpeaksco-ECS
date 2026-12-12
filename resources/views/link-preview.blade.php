<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ trim(config('app.name').' — '.trim((string) config('app.company_name'))) }}</title>
    @include('partials.og-meta')
</head>
<body>
    <h1>{{ config('app.company_name') }}</h1>
    <p>{{ config('app.name') }} — منظومة المراسلات الإلكترونية</p>
</body>
</html>
