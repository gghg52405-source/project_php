<?php
try {
    $db = new PDO("sqlite:app.db");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create table if it doesn't exist (Self-healing)
    $db->exec("CREATE TABLE IF NOT EXISTS staff (id INTEGER PRIMARY KEY, fname TEXT, lname TEXT, pos TEXT)");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $sql = "INSERT INTO staff (fname, lname, pos) VALUES (?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([$_POST['f'], $_POST['l'], $_POST['p']]);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    $data = $db->query("SELECT * FROM staff ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>គ្រប់គ្រងបុគ្គលិក</title>
    <style>
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #f4f7f6;
            --text-dark: #333;
            --border-color: #ddd;
        }

        body {
            font-family: 'Kantumruy Pro', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: var(--text-dark);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2, h3 {
            color: var(--primary-color);
            border-bottom: 2px solid var(--secondary-color);
            padding-bottom: 10px;
        }

        /* Form Styling */
        .form-group {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
            margin-bottom: 30px;
            background: var(--secondary-color);
            padding: 20px;
            border-radius: 8px;
        }

        .input-box label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9em;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background-color: var(--primary-color);
            color: white;
            padding: 11px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #357abd;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            text-align: left;
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background-color: var(--primary-color);
            color: white;
            text-transform: uppercase;
            font-size: 0.85em;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #888;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-group {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="fas fa-user-plus"></i> បញ្ចូលបុគ្គលិកថ្មី</h2>
    
    <form method="POST">
        <div class="form-group">
            <div class="input-box">
                <label>នាមខ្លួន</label>
                <input type="text" name="f" placeholder="ឧ. សុខ" required>
            </div>
            <div class="input-box">
                <label>នាមត្រកូល</label>
                <input type="text" name="l" placeholder="ឧ. ជា" required>
            </div>
            <div class="input-box">
                <label>តួនាទី</label>
                <input type="text" name="p" placeholder="ឧ. IT Support">
            </div>
            <button type="submit">រក្សាទុក</button>
        </div>
    </form>

    <h3>បញ្ជីបុគ្គលិកសរុប</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">ID</th>
                <th style="width: 50%;">ឈ្មោះពេញ</th>
                <th style="width: 40%;">តួនាទី</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($data) > 0): ?>
                <?php foreach($data as $row): ?>
                <tr>
                    <td>#<?= $row['id'] ?></td>
                    <td><strong><?= htmlspecialchars($row['fname'] . " " . $row['lname']) ?></strong></td>
                    <td><?= htmlspecialchars($row['pos']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="no-data">មិនទាន់មានទិន្នន័យនៅឡើយទេ</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
