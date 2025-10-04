<!DOCTYPE html>
<html>
<head>
    <title>Hasil Lokasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f8fa;
            color: #333;
            margin: 40px auto;
            max-width: 600px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        h1 {
            color: #2c3e50;
            font-size: 1.8em;
            margin-bottom: 20px;
            text-align: center;
        }

        ul {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
        }

        ul li {
            background-color: #e9f0f7;
            margin-bottom: 10px;
            padding: 12px 15px;
            border-radius: 5px;
            font-size: 1.1em;
            border-left: 5px solid #3498db;
        }

        a {
            display: inline-block;
            text-decoration: none;
            color: #fff;
            background-color: #3498db;
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
            text-align: center;
            font-size: 1.1em;
        }

        a:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <h1>Lokasi Berdasarkan Titik Koordinat ({{ $lat }}, {{ $long }})</h1>
    <ul>
        <li>Provinsi: {{ $data['province'] }}</li>
        <li>Kota/Kabupaten: {{ $data['city'] }}</li>
        <li>Kecamatan: {{ $data['subdistrict'] }}</li>
        <li>Kelurahan/Desa: {{ $data['village'] }}</li>
    </ul>
    <a href="/">Cari lagi</a>
</body>
</html>
