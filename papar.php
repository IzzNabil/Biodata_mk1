<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Senarai Biodata Pelajar</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
        margin: 0;
        padding: 18px;
        font-size: 13px;
    }

    .container {
        max-width: 360px;
        margin: 0 auto;
        background-color: #ffffff;
        padding: 18px 20px;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }

    h2 {
        margin: 0 0 12px 0;
        font-size: 18px;
        color: #222222;
        text-align: center;
    }

    label {
        display: block;
        margin-top: 10px;
        margin-bottom: 4px;
        font-weight: bold;
        color: #333333;
        font-size: 12.5px;
    }

    input[type="text"],
    textarea {
        width: 100%;
        padding: 7px 9px;
        border: 1px solid #cccccc;
        border-radius: 5px;
        font-size: 13px;
        box-sizing: border-box;
    }

    textarea {
        rows: 2;
        min-height: 54px;
    }

    input[type="text"]:focus,
    textarea:focus {
        outline: none;
        border-color: #2563eb;
    }

    .radio-group {
        display: flex;
        gap: 14px;
        margin-top: 4px;
    }

    .radio-group label {
        display: flex;
        align-items: center;
        gap: 5px;
        margin: 0;
        font-weight: normal;
        cursor: pointer;
    }

    button {
        width: 100%;
        margin-top: 16px;
        padding: 8px 12px;
        background-color: #2563eb;
        color: #ffffff;
        border: none;
        border-radius: 5px;
        font-size: 13.5px;
        font-weight: bold;
        cursor: pointer;
    }

    button:hover {
        background-color: #1d4ed8;
    }

    .link-bawah {
        display: block;
        text-align: center;
        margin-top: 12px;
        color: #2563eb;
        text-decoration: none;
        font-size: 12.5px;
    }

    .link-bawah:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
    <h2>Senarai Biodata Pelajar</h2>

    <?php if (isset($_GET["status"]) && $_GET["status"] == "berjaya"): ?>
        <p style="color: green;"><strong>Biodata berjaya disimpan!</strong></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Bil.</th>
            <th>Nama Penuh</th>
            <th>No. Matrik</th>
            <th>Program</th>
            <th>Jantina</th>
            <th>No. Telefon</th>
            <th>Alamat</th>
        </tr>

        <?php
        $fail = "biodata.txt";
        if (file_exists($fail) && filesize($fail) > 0) {
            $baris = file($fail, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $bil = 1;

            foreach ($baris as $item) {
                $data = explode("|", $item);
                echo "<tr>";
                echo "<td>" . $bil++ . "</td>";
                echo "<td>" . ($data[0] ?? "-") . "</td>";
                echo "<td>" . ($data[1] ?? "-") . "</td>";
                echo "<td>" . ($data[2] ?? "-") . "</td>";
                echo "<td>" . ($data[3] ?? "-") . "</td>";
                echo "<td>" . ($data[4] ?? "-") . "</td>";
                echo "<td>" . ($data[5] ?? "-") . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Tiada data biodata lagi.</td></tr>";
        }
        ?>
    </table>

    <br>
    <a href="index.php">Kembali ke Borang</a>
</body>
</html>