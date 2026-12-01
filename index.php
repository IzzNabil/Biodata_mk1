<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Biodata Pelajar</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
        margin: 0;
        padding: 12px;
        font-size: 12px;
    }

    .container {
        max-width: 280px;
        margin: 0 auto;
        background-color: #ffffff;
        padding: 12px 14px;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    h2 {
        margin: 0 0 8px 0;
        font-size: 15px;
        color: #222222;
        text-align: center;
    }

    label {
        display: block;
        margin-top: 7px;
        margin-bottom: 3px;
        font-weight: bold;
        color: #333333;
        font-size: 11.5px;
    }

    input[type="text"],
    textarea {
        width: 100%;
        padding: 5px 7px;
        border: 1px solid #cccccc;
        border-radius: 4px;
        font-size: 12px;
        box-sizing: border-box;
    }

    textarea {
        min-height: 40px;
    }

    input[type="text"]:focus,
    textarea:focus {
        outline: none;
        border-color: #2563eb;
    }

    .radio-group {
        display: flex;
        gap: 10px;
        margin-top: 3px;
    }

    .radio-group label {
        display: flex;
        align-items: center;
        gap: 4px;
        margin: 0;
        font-weight: normal;
        font-size: 11.5px;
        cursor: pointer;
    }

    button {
        width: 100%;
        margin-top: 10px;
        padding: 6px 10px;
        background-color: #2563eb;
        color: #ffffff;
        border: none;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
        cursor: pointer;
    }

    button:hover {
        background-color: #1d4ed8;
    }

    .link-bawah {
        display: block;
        text-align: center;
        margin-top: 8px;
        color: #2563eb;
        text-decoration: none;
        font-size: 11.5px;
    }

    .link-bawah:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
    <h2>Borang Biodata Pelajar</h2>
    <form action="proses.php" method="POST">
        <label>Nama Penuh:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>No. Matrik / ID Pelajar:</label><br>
        <input type="text" name="no_matrik" required><br><br>

        <label>Program / Kursus:</label><br>
        <input type="text" name="program" required><br><br>

        <label>Jantina:</label><br>
        <input type="radio" name="jantina" value="Lelaki" required> Lelaki
        <input type="radio" name="jantina" value="Perempuan"> Perempuan<br><br>

        <label>No. Telefon:</label><br>
        <input type="text" name="telefon" required><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" rows="3" cols="30" required></textarea><br><br>

        <button type="submit">Simpan Biodata</button>
    </form>
</body>
</html>