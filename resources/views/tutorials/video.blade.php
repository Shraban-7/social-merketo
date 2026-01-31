<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $video['title'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            overflow: hidden;
        }

        .video-container {
            width: 100vw;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: black;
        }

        video {
            max-width: 100%;
            max-height: 100%;
        }
    </style>
</head>

<body class="p-0 m-0">
    <div class="video-container">
        <video autoplay loop muted controls>
            <source src="{{ storage_url('/tutorials/'.$video['src']) }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
</body>

</html>