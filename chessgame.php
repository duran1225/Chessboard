<!DOCTYPE html>
<html>
<head>
    <title>Chess Board Game</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 30px;
        }
        table {
            border-collapse: collapse;
            margin: 20px auto;
        }
        td {
            width: 30px;
            height: 30px;
            text-align: center;
            vertical-align: middle;
            font-size: 18px;
            font-weight: bold;
        }
        caption {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    
    <?php
    echo "<table border='1' width='270px'>";
    echo "<caption>Chess Board</caption>";

    // Define chess pieces using Unicode
    $pieces = [
        ["&#9820;", "&#9822;", "&#9821;", "&#9819;", "&#9818;", "&#9821;", "&#9822;", "&#9820;"],
        ["&#9823;", "&#9823;", "&#9823;", "&#9823;", "&#9823;", "&#9823;", "&#9823;", "&#9823;"],
        ["", "", "", "", "", "", "", ""],
        ["", "", "", "", "", "", "", ""],
        ["", "", "", "", "", "", "", ""],
        ["", "", "", "", "", "", "", ""],
        ["&#9817;", "&#9817;", "&#9817;", "&#9817;", "&#9817;", "&#9817;", "&#9817;", "&#9817;"],
        ["&#9814;", "&#9816;", "&#9815;", "&#9813;", "&#9812;", "&#9815;", "&#9816;", "&#9814;"]
    ];

    // Generate chessboard using nested loops
    for ($row = 0; $row < 8; $row++) {
        echo "<tr>";
        for ($col = 0; $col < 8; $col++) {
            // Determine square color
            $color = (($row + $col) % 2 == 0) ? "#FFFFFF" : "#000000";
            $piece = $pieces[$row][$col];
            
            // Adjust text color for visibility
            $textColor = ($color == "#000000") ? "white" : "black";
            
            echo "<td bgcolor='$color' style='color: $textColor;'>$piece</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
    ?>
</body>
</html>
