<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Ajax Load Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="main-container">
    <header id="header">
        <h1>PHP with Ajax</h1>
    </header>

    <div id="button-section">
        <button id="load-button">Load Data</button>
    </div>

    <div id="table-container">
        <table id="table-data">
            <thead>
                <tr>
                </tr>
            </thead>
            <tbody>
                
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
$(document).ready(function(){
    $("#load-button").on("click", function(){
        $.ajax({
            url: "ajax-load.php",
            type: "POST",
            success: function(data){
                $("#table-data").html(data);
            }
        });
    });
});
</script>
</body>
</html>