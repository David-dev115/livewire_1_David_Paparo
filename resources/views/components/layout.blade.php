<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Livewire</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <x-navbar></x-navbar>

    <header class="container-fluid header-custom d-flex align-items-center justify-content-center">
        <div class="row">
            <div class="col-12">
                <h1>Livewire</h1>
            </div>
        </div>
    </header>

    <section class="container-fluid section-1 d-flex align-items-center justify-content-center">
        <div class="d-flex justify-content-center">
            {{$slot}}
        </div>
    </section>

</body>

</html>