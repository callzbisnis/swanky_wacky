<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swanky Wacky</title>
    <style>
        table {
            width: 100%;
        }

        th {

            font-size: 30px;
        }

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
            top: 80px;
            right: 60px;
            width: 100%;
            color: black;
            font-family: Porto Grande PERSONAL USE;
            font-weight: bolder;
            padding: 5px 0 15px 0;
            text-align: center;
            font-size: 30px;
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

        /* Gaya umum modal */
        .modal {
            display: none;
            /* Tersembunyi secara default */
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        /* Konten modal */
        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 400px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.3s ease;
        }

        /* Tombol close */
        .close {
            color: #aaa;
            float: right;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: red;
        }

        /* Animasi */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Tombol */
        button {
            width: auto;
            height: auto;
            width: fit-content;
            padding: 10px 15px;
            margin: 5px;
            border: none;
            background-color: #007BFF;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .logout {
            padding: 10px 15px;
            margin: 0 0 0 20px;
            border: none;
            background-color: #BE123C;
            color: #FFFFFF;
            border-radius: 5px;
            cursor: pointer;
        }

        .logout:hover {
            background-color: #9F1239;
        }

        .delete {
            padding: 10px 15px;
            border: none;
            background-color: #BE123C;
            color: #FFFFFF;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete:hover {
            background-color: #9F1239;
        }
    </style>
</head>

<body>
    <!-- Checkbox untuk toggle -->
    <input type="checkbox" id="menu-toggle">

    <!-- Tombol hamburger -->
    <label for="menu-toggle" class="menu-icon">&#9776;</label>
    <header>
        <button id="openModal1">Upload</button>
        <a href="logout"><button class="logout">LogOut</button>
            <center>
                <table>
                    <tr>
                        <td id="myText">Hi {{ Auth::user()->name }} Welcome Back!</td>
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
    {{-- {Super-Admin} --}}
    @if (Auth::user()->role == 'super-admin')
        <main>
            {{---------- View Home Index ----------}}
            <section>
                <div class="zigzag-container">
                    @foreach($isian as $item)
                        <div class="zigzag-item">
                            <form action="{{ route('blog.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Are You Sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete">Delete Post</button>
                            </form>

                            <a href="post/{{ $item->id }}"><button>Edit Post</button></a>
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

        {{---------- Modal Untuk Upload ----------}}
        <div id="modal1" class="modal">
            <div class="modal-content">
                <span class="close" data-modal="modal1">&times;</span>
                <br>
                <center>
                    <h1>Post A Blog</h1>
                </center>
                <form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <table align="center">
                        <tr>
                            <td>Title</td>
                            <td>:</td>
                            <td><input type="text" name="title"></td>
                        </tr>
                        <tr>
                            <td>Picture</td>
                            <td>:</td>
                            <td><input type="file" name="image"></td>
                        </tr>
                        <tr>
                            <td>Description</td>
                            <td>:</td>
                            <td><textarea name="description" rows="10" cols="35"></textarea></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td align="right"><input type="submit" name="submit"></td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>

        {{---------- Modal Untuk Tambah User ----------}}
        <div id="modal2" class="modal">
            <div class="modal-content">
                <span class="close" data-modal="modal2">&times;</span>
                <br>
                <center>
                    <h1>Create Account</h1>
                </center>
                <form action="{{ route('User.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <table align="center">
                        <tr>
                            <td>Name</td>
                            <td>:</td>
                            <td><input type="text" name="name"></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>:</td>
                            <td><input type="email" name="email"></td>
                        </tr>
                        <tr>
                            <td>Password</td>
                            <td>:</td>
                            <td><input type="password" name="password"></td>
                        </tr>
                        <tr>
                            <td>Role</td>
                            <td>:</td>
                            <td>
                                <select name="role" id="role">
                                    <option value="">Level User</option>
                                    <option value="super-admin">Super Admin</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td align="right"><input type="submit" name="submit"></td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    @endif

    @if (Auth::user()->role == 'admin')
        <main>
            {{---------- View Home Index ----------}}
            <section>
                <div class="zigzag-container">
                    @foreach($isian as $item)
                        <div class="zigzag-item">
                            <form action="{{ route('blog.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Are You Sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete">Delete Post</button>
                            </form>

                            <a href="post/{{ $item->id }}"><button>Edit Post</button></a>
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

        {{---------- Modal Untuk Upload ----------}}
        <div id="modal1" class="modal">
            <div class="modal-content">
                <span class="close" data-modal="modal1">&times;</span>
                <br>
                <center>
                    <h1>Post A Blog</h1>
                </center>
                <form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <table align="center">
                        <tr>
                            <td>Title</td>
                            <td>:</td>
                            <td><input type="text" name="title"></td>
                        </tr>
                        <tr>
                            <td>Picture</td>
                            <td>:</td>
                            <td><input type="file" name="image"></td>
                        </tr>
                        <tr>
                            <td>Description</td>
                            <td>:</td>
                            <td><textarea name="description" rows="10" cols="35"></textarea></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td align="right"><input type="submit" name="submit"></td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    @endif

    {{---------- JS Modal ----------}}
    <script>
        // Fungsi untuk membuka modal
        function openModal(id) {
            document.getElementById(id).style.display = "block";
        }

        // Fungsi untuk menutup modal
        function closeModal(id) {
            document.getElementById(id).style.display = "none";
        }

        // Event listener tombol buka
        document.getElementById("openModal1").addEventListener("click", () => openModal("modal1"));
        document.getElementById("openModal2").addEventListener("click", () => openModal("modal2"));

        // Event listener tombol close
        document.querySelectorAll(".close").forEach(btn => {
            btn.addEventListener("click", function () {
                closeModal(this.getAttribute("data-modal"));
            });
        });

        // Tutup modal jika klik di luar konten
        window.addEventListener("click", function (event) {
            document.querySelectorAll(".modal").forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = "none";
                }
            });
        });
    </script>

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