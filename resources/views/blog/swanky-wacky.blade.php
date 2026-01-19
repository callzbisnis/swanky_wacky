<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swacky Wanky</title>
    <style>
        .zigzag-item {
            padding: 30px;
            margin-bottom: 40px;
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease;
            display: flex;
            align-items: center;
        }

        .zigzag-item.show {
            align-items: center;
            display: flex;
            opacity: 1;
            transform: translateY(0);
        }

        .zigzag-item img {
            margin: 25px 0 0 0;
            max-width: 300px;
            height: auto;
            border-radius: 8px;
        }

        .zigzag-item .title {
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
            font-weight: bold;
            font-size: 30px;
        }

        .zigzag-item .deskripsi {
            text-align: left;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 20px;
            margin: 0 25px 0 25px;
        }

        .zigzag-item:nth-child(even) {
            text-align: right;
            flex-direction: row-reverse;
        }

        @media (max-width: 768px) {
            header {
                padding: 30px 10px;
            }

            section {
                padding: 50px 15px;
            }
        }

        /* Reset dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        /* Header */
        header {
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
            height: 190px;
            /* tinggi awal */
            background: white;
            transition: height 0.3s ease;
            /* transisi halus */
            z-index: 1000;
        }

        /* Header kecil */
        body.shrink header {
            height: 80px;
            /* tinggi setelah mengecil */
        }

        .gambar {
            position: fixed;
            padding: 0 0 15px 0;
            top: 40px;
            right: 30px;
            width: 130px;
            height: 130px;
            transition: height 0.3s ease;
            /* transisi halus */
            z-index: 1000;
        }

        body.shrink .gambar {
            top: 0;
            padding: 5px 0 15px 0;
            right: 20px;
            width: 90px;
            height: 90px;
            /* tinggi setelah mengecil */
        }

        /* Konten panjang untuk scroll */
        main {
            margin-top: 0;
            padding: 10px;
            background: #f4f4f4;
            min-height: 2000px;
        }

        #myText {
            position: fixed;
            top: 60px;
            right: 35px;
            width: 100%;
            color: black;
            font-family: Porto Grande PERSONAL USE;
            font-weight: bolder;
            padding: 5px 0 15px 0;
            text-align: center;
            font-size: 60px;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        /* Class untuk menyembunyikan */
        .hidden {
            transform: translateY(-100%);
            opacity: 0;
        }

        /* Sembunyikan checkbox */
        #menu-toggle {
            display: none;
        }

        /* Tombol hamburger */
        .menu-icon {
            position: fixed;
            top: 8px;
            left: 8px;
            font-size: 28px;
            cursor: pointer;
            z-index: 1001;
            color: black;
            padding: 8px 12px;
            border-radius: 4px;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            /* tersembunyi */
            width: 250px;
            height: 100%;
            background-color: #222;
            color: white;
            padding-top: 60px;
            transition: left 0.3s ease;
            z-index: 1000;
        }

        .sidebar a {
            display: block;
            padding: 15px 20px;
            text-decoration: none;
            color: white;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background-color: #444;
        }

        /* Tombol close (X) */
        .close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
            color: white;
        }

        /* Saat checkbox dicentang, sidebar muncul */
        #menu-toggle:checked~.sidebar {
            left: 0;
        }

        /* Sembunyikan tombol hamburger saat menu terbuka */
        #menu-toggle:checked+label.menu-icon {
            display: none;
        }
    </style>
</head>

<body>
    <!-- Checkbox untuk toggle -->
    <input type="checkbox" id="menu-toggle">

    <!-- Tombol hamburger -->
    <label for="menu-toggle" class="menu-icon">&#9776;</label>
    <header>
        <center>
            <table>
                <tr>
                    <td id="myText">Hi,Welcome to</td>
                    <td><img src="{{ asset('storage/images/Logo SwankyWacky.png') }}" class="gambar"></td>
                </tr>
            </table>
        </center>
    </header>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Tombol close -->
        <label for="menu-toggle" class="close-btn">&times;</label>
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="#">Contact</a>
    </div>
    <main>
        {{-- View Home Index --}}
        <section>
            <div class="zigzag-container">
                @foreach($isian as $item)
                    <div class="zigzag-item">
                        <div>
                            <div class="title">{{ $item->title }}</div>
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}">
                        </div>
                        <div class="deskripsi">
                            {{ \Illuminate\Support\Str::words($item->description, 15, '...') }}
                            <a href="article/{{ $item->id }}/{{ $item->title }}">Read More</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        <br>
    </main>

    {{-- Untuk Konten Utama --}}
    <script>
        const contents = document.querySelectorAll('.zigzag-item');

        function checkScroll() {
            const triggerBottom = window.innerHeight * 0.65;
            contents.forEach(content => {
                const contentTop = content.getBoundingClientRect().top;
                if (contentTop < triggerBottom) {
                    content.classList.add('show');
                } else {
                    content.classList.remove('show');
                }
            });
        }

        window.addEventListener('scroll', checkScroll);
        window.addEventListener('load', checkScroll);
    </script>

    {{-- Untuk Gambar --}}
    <script>
        // Event scroll
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                document.body.classList.add('shrink'); // mengecil
            } else {
                document.body.classList.remove('shrink'); // kembali besar
            }
        });
    </script>

    {{-- Untuk Tulisan --}}
    <script>
        const textElement = document.getElementById("myText");

        window.addEventListener("scroll", function () {
            // Jika scroll ke bawah
            if (window.scrollY > 50) {
                textElement.classList.add("hidden");
            }
            // Jika scroll ke atas
            else {
                textElement.classList.remove("hidden");
            }
        });
    </script>
</body>

</html>