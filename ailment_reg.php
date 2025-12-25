<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include DB connection
require 'db_connection.php';

// If this is an AJAX request
if (isset($_GET['ajax']) && isset($_GET['q'])) {
    header('Content-Type: application/json');

    $search = mysqli_real_escape_string($con, $_GET['q']);
    $response = [
        'suggestions' => [],
        'html' => ''
    ];

    $query = "SELECT * FROM ailment_tab
              WHERE ailment_name LIKE '%$search%'
                 OR symptoms LIKE '%$search%'
                 OR treatment LIKE '%$search%'
              LIMIT 10";

    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $html = "<table>
                    <tr><th>Ailment</th><th>Symptoms</th><th>Treatment</th><th>Severity</th></tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $response['suggestions'][] = $row['ailment_name'];
            $html .= "<tr>
                        <td>" . htmlspecialchars($row['ailment_name']) . "</td>
                        <td>" . htmlspecialchars($row['symptoms']) . "</td>
                        <td>" . htmlspecialchars($row['treatment']) . "</td>
                        <td>" . htmlspecialchars($row['severity']) . "</td>
                      </tr>";
        }

        $html .= "</table>";
        $response['html'] = $html;
    }

    echo json_encode($response);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Live Ailment Search</title>
    <style>
        body { font-family: Arial; }
        .search-box {
            width: 50%;
            margin: 50px auto;
            text-align: center;
            position: relative;
        }
        #search {
            width: 80%;
            padding: 10px;
            font-size: 16px;
        }
        .suggestions {
            width: 80%;
            margin: 0 auto;
            border: 1px solid #ccc;
            display: none;
            background: #fff;
            position: absolute;
            left: 10%;
            top: 100%;
            z-index: 9999;
        }
        .suggestions div {
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }
        .suggestions div:hover {
            background-color: #f1f1f1;
        }
        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 90%;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<div class="search-box">
    <h2>Live Ailment Search</h2>
    <input type="text" id="search" placeholder="Start typing a symptom or ailment...">
    <div class="suggestions" id="suggestions"></div>
</div>

<div id="result"></div>

<script>
document.getElementById('search').addEventListener('keyup', function () {
    let query = this.value;

    if (query.length > 1) {
        let xhr = new XMLHttpRequest();
        xhr.open("GET", "<?php echo basename(__FILE__); ?>?ajax=1&q=" + encodeURIComponent(query), true);
        xhr.onload = function () {
            if (this.status === 200) {
                let data = JSON.parse(this.responseText);
                let suggestionsBox = document.getElementById('suggestions');
                let resultBox = document.getElementById('result');

                // Display search result table
                if (data.html) {
                    resultBox.innerHTML = data.html;
                } else {
                    resultBox.innerHTML = '';
                }

                // Display autocomplete suggestions
                if (data.suggestions.length > 0) {
                    suggestionsBox.style.display = 'block';
                    suggestionsBox.innerHTML = data.suggestions.map(item =>
                        `<div onclick="selectSuggestion('${item}')">${item}</div>`
                    ).join('');
                } else {
                    suggestionsBox.style.display = 'none';
                }
            }
        };
        xhr.send();
    } else {
        document.getElementById('suggestions').style.display = 'none';
        document.getElementById('result').innerHTML = '';
    }
});

function selectSuggestion(text) {
    document.getElementById('search').value = text;
    document.getElementById('suggestions').style.display = 'none';

    // Trigger another search with full value
    let event = new Event('keyup');
    document.getElementById('search').dispatchEvent(event);
}
</script>

</body>
</html>
