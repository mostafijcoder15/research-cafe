<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Session expired &bull; Research Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body class="bg-info-subtle">

    <div class="rounded-4 shadow-sm m-5 p-5 bg-primary-subtle text-center">
        <h1 class="text-secondary"><i>Your Research Cafe session has ended</i></h1>
        <p class="text-secondary mt-3">
            Please sign in again to continue. If you keep landing back on this page,
            clear your browser cookies for this site and try once more.
        </p>
        <a href="{{ $loginUrl }}" class="btn btn-primary mt-3">Go to login</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
