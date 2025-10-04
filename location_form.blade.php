<!DOCTYPE html>
<html>
<head>
    <title>Pencarian Lokasi Berdasarkan Koordinat</title>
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
            margin-bottom: 30px;
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        label {
            font-size: 1.1em;
            color: #2c3e50;
            display: flex;
            flex-direction: column;
        }

        input[type="text"] {
            margin-top: 6px;
            padding: 10px 12px;
            font-size: 1em;
            border: 2px solid #3498db;
            border-radius: 5px;
            outline-color: #2980b9;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus {
            border-color: #2980b9;
        }

        button {
            background-color: #3498db;
            color: white;
            font-weight: bold;
            font-size: 1.1em;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <h1>Cari Lokasi dengan Titik Koordinat</h1>
    <form action="/location" method="GET">
        <label for="lat">Latitude:
            <input type="text" id="lat" name="lat" value="" required>
        </label>
        <label for="long">Longitude:
            <input type="text" id="long" name="long" value="" required>
        </label>
        <button type="submit">Cari Lokasi</button>
    </form>
</body>
</html>
