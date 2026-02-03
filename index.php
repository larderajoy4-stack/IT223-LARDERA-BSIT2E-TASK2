<?php
// Database connection (fixed syntax)
$conn = mysqli_connect(hostname: "localhost", username: "root", password: "", database: "school_db");

if (!$conn) {
    die("Connection failed");
}

// COUNT
$count_sql = "SELECT COUNT(*) AS total FROM students";
$count_result = mysqli_query(mysql: $conn, query: $count_sql);
$count_row = mysqli_fetch_assoc(result: $count_result);

// AVG
$avg_sql = "SELECT AVG(grade) AS average_grade FROM students";
$avg_result = mysqli_query(mysql: $conn, query: $avg_sql);
$avg_row = mysqli_fetch_assoc(result: $avg_result);

// UPPER
$upper_sql = "SELECT UPPER(name) AS upper_name FROM students";
$upper_result = mysqli_query(mysql: $conn, query: $upper_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>IT223 SQL Functions</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #4b79a1, #283e51);
            padding: 40px 20px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px #000;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
        }

        th {
            background-color: #4b79a1;
            color: #ffffff;
            font-size: 16px;
        }

        tr:nth-child(even) {
            background-color: #f4f6f8;
        }

        tr:hover {
            background-color: #e0e7ef;
        }

        td a {
            color: #4b79a1;
            text-decoration: none;
            font-weight: bold;
        }

        td a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>IT223  Advanced Database Systems</h2>

<table>
    <tr>
        <th>SQL Function</th>
        <th>Description</th>
        <th>Example Code</th>
        <th>Example Output</th>
    </tr>

    <tr>
        <td>COUNT</td>
        <td>Counts the number of students</td>
        <td>SELECT COUNT(*) FROM students;</td>
        <td><?php echo $count_row['total']; ?></td>
    </tr>

    <tr>
        <td>AVG</td>
        <td>Gets the average grade</td>
        <td>SELECT AVG(grade) FROM students;</td>
        <td><?php echo round(num: $avg_row['average_grade'], precision: 2); ?></td>
    </tr>

    <tr>
        <td>UPPER</td>
        <td>Converts names to uppercase</td>
        <td>SELECT UPPER(name) FROM students;</td>
        <td>
            <?php
            while ($row = mysqli_fetch_assoc(result: $upper_result)) {
                echo $row['upper_name'] . "<br>";
            }
            ?>
        </td>
    </tr>

</table>

</body>
</html>
