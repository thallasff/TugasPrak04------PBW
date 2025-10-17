<!DOCTYPE html>
<html>
<head>
    <title>Halaman Kontak</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* Basic reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        h1 {
            margin-bottom: 15px;
            color: #333;
        }

        p {
            margin-bottom: 20px;
            color: #666;
        }

        ul {
            list-style: none;
            padding: 0;
            margin-bottom: 20px;
            text-align: left;
        }

        li {
            margin-bottom: 10px;
            color: #444;
        }

        li strong {
            display: inline-block;
            width: 70px;
        }

        footer {
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        footer a {
            text-decoration: none;
            color: #007BFF;
            margin: 0 10px;
            font-size: 14px;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>Kontak Kami</h1>
        <p>Silakan hubungi kami melalui informasi berikut:</p>

        <ul>
            <li><strong>Email:</strong> thallasff05@gmail.com</li>
            <li><strong>Telepon:</strong> 0857-1691-4119</li>
        </ul>

        <footer>
            <a href="/">Halaman Utama</a>
            <a href="/tentang-kami">Tentang Kami</a>
        </footer>
    </div>

</body>
</html>
