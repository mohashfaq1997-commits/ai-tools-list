<?php
// Path to your JSON file
$jsonFile = 'AiToolsList.json';

// Read the JSON file
$jsonData = file_get_contents($jsonFile);

// Decode JSON to PHP array
$data = json_decode($jsonData, true);

// Check if JSON is valid
if (!$data) {
    die("Invalid JSON data");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AI Tools Directory</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f8f8;
        margin: 0;
        padding: 20px;
    }
    h1 {
        text-align: center;
    }
    .tool-list {
        max-width: 1200px;
        margin: auto;
    }
    .tool-card {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 10px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: transform 0.1s ease;
    }
    .tool-card:hover {
        transform: scale(1.01);
    }
    .tool-title {
        font-size: 18px;
        font-weight: bold;
    }
    .tool-desc {
        margin: 8px 0;
        color: #555;
    }
    .tool-link {
        display: inline-block;
        margin-top: 5px;
        text-decoration: none;
        color: #007BFF;
        font-weight: bold;
    }
    .tool-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<h1>AI Tools Directory</h1>
<div class="tool-list">
<?php foreach ($data as $tool): ?>
    <div class="tool-card">
        <div class="tool-title"><?php echo htmlspecialchars($tool['handle']); ?></div>
        <div class="tool-desc"><?php echo htmlspecialchars($tool['description']); ?></div>
        <a class="tool-link" href="<?php echo htmlspecialchars($tool['website']); ?>" target="_blank">Visit Website</a>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
