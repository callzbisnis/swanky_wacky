<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isian->title }}</title>
    <style>
        img {
            margin: 10px 0 10px 0;
            max-width: 300px;
            height: auto;
            border-radius: 8px;
        }

        h1 {
            font-family: 'Times New Roman', Times, serif;
        }

        .desc {
            font-family: Arial, Helvetica, sans-serif;
        }
    </style>
</head>

<body>
    <form action="{{ route('blog.article', ['id' => $isian->id, 'title' => $isian->title]) }}">
        <center><h1>{{ $isian->title }}</h1></center>
        <br>
        <center><img src="{{ asset('storage/' . $isian->image) }}" alt="{{ $isian->title }}"></center>
        <br>
        <div class="desc">
            {{ $isian->description }}
        </div>
    </form>
</body>

</html>