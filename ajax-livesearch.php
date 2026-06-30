<?php

$search_value = $_POST["search"];

$conn = mysqli_connect("localhost", "root", "", "test") or die("Connection failed");

$sql = "SELECT * FROM student1 WHERE first_name LIKE '%{$search_value}%' OR last_name LIKE '%{$search_value}%'";
$result = mysqli_query($conn, $sql) or die("SQL Query Failed.");
$output = "";

if (mysqli_num_rows($result) > 0) {
    $output = '<table class="styled-table">
                <tr>
                    <th>Id</th>
                    <th style="text-align: center";>Name</th>
                    <th width="90px">Edit</th>
                    <th width="90px">Delete</th>
                </tr>';

    while ($row = mysqli_fetch_assoc($result)) {
        $output .= "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['first_name']} {$row['last_name']}</td>
                        <td align='center'><button Class='edit-btn' data-eid='{$row['id']}'>Edit</button></td>
                        <td align='center'><button Class='delete-btn' data-id='{$row['id']}'>Delete</button></td>
                    </tr>";
    }
    $output .= "</table>";

    mysqli_close($conn);

    echo $output;
} else {
    echo "<h2>NO Record Found</h2>";
}
