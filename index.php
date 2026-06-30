<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Records with PHP & Ajax</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 600px;
            margin: auto;
            background: #fff;
            border: 1px solid #ccc;
        }

        .header {
            background: #ffcc66;
            padding: 15px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .input-bar {
            background: #40e0d0;
            padding: 15px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        input {
            padding: 5px;
            border: none;
        }

        button {
            padding: 5px 15px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #66b3ff;
            color: #000;
            padding: 10px;
            text-align: left;
            border: 1px solid #ccc;
        }

        td {
            padding: 10px;
            border: 1px solid #ccc;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .delete-btn {
            background: #d11507;
            color: white;
            border: 0;
            padding: 4px 10px;
            border-radius: 3px;
            cursor: pointer;
        }

        .edit-btn {
            background: #0eca08;
            color: white;
            border: 0;
            padding: 4px 10px;
            border-radius: 3px;
            cursor: pointer;
        }

        #model {
            background: rgba(0, 0, 0, 0.7);
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            z-index: 100;
            display: none;
        }

        #model-form {
            background: #fff;
            width: 30%;
            position: relative;
            top: 20%;
            left: calc(50% - 15%);
            padding: 4px;
            border-radius: 4px;
        }

        #model-form h2 {
            text-align: center;
        }

        #close-btn {
            background: red;
            color: white;
            width: 30px;
            height: 30px;
            line-height: 30px;
            text-align: center;
            border-radius: 50%;
            position: absolute;
            top: -15px;
            right: -15px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">Add Records with PHP & Ajax
            <div id="search-bar">
                Search : <input type="text" id="search" autocomplete="off">
            </div>
        </div>

        <div class="input-bar">
            First Name : <input type="text" id="fname">
            Last Name : <input type="text" id="lname">
            <button id="save-button">Save</button>
        </div>

        <table id="table-data">
            <!-- Data yahan Ajax se load hoga -->
        </table>

        <div id="model">
            <div id="model-form">
                <h2>Edit Form</h2>
                <table cellpadding="0" width="100%">
                </table>
                <div id="close-btn">X</div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $(document).ready(function() {
            function loadTable() {
                $.ajax({
                    url: "ajax-load.php",
                    type: "POST",
                    success: function(data) {
                        $("#table-data").html(data);
                    }
                });
            }
            loadTable();

            // Insert Data
            $("#save-button").on("click", function(e) {
                e.preventDefault();
                var fname = $("#fname").val();
                var lname = $("#lname").val();

                if (fname == "" || lname == "") {
                    alert("All fields are required.");
                } else {
                    $.ajax({
                        url: "ajax-insert.php",
                        type: "POST",
                        data: {
                            first_name: fname,
                            last_name: lname
                        },
                        success: function(data) {

                            if (data.trim() == "1") {
                                loadTable();
                                $("#fname").val("");
                                $("#lname").val("");

                                // ✅ Success Alert
                                alert("Data has been inserted successfully.");

                            } else {
                                alert("Can't save record.");
                            }

                        }
                    });
                }
            });

            //Delete Records
            $(document).on("click", ".delete-btn", function() {
                if (confirm("Do you want to delete this record ?")) {
                    var studentId = $(this).data("id");
                    var element = this;

                    $.ajax({
                        url: "ajax-delete.php",
                        type: "POST",
                        data: {
                            id: studentId
                        },
                        success: function(data) {
                            if (data == 1) {
                                $(element).closest("tr").fadeOut(function(){
                                    alert("Data has been deleted Successfully.")
                                });
                            } else {
                                alert("Can't Delete record.");
                            }
                        }
                    });
                }
            });

            ///   Update Function 
            // Show Model Box
            $(document).on("click", ".edit-btn", function() {
                $("#model").show();
                var studentId = $(this).data("eid");
                $.ajax({
                    url: "ajax-update-form.php",
                    type: "POST",
                    data: {
                        id: studentId
                    },
                    success: function(data) {
                        $("#model-form table").html(data);
                    }
                })
            });
            // Hide Button
            $("#close-btn").on("click", function() {
                $("#model").hide();
            })
            // Save Update form
            $(document).on("click", "#edit_submit", function() {
                var stuId = $("#edit_id").val();
                var fname = $("#edit_fname").val();
                var lname = $("#edit_lname").val();

                $.ajax({
                    url: "ajax-submit-form.php",
                    type: "POST",
                    data: {
                        id: stuId,
                        first_name: fname,
                        last_name: lname
                    },
                    success: function(data) {
                        if (data == 1) {
                            $("#model").hide();
                            alert("Data has been updated Successfully.");
                            loadTable();
                        }
                    }

                })
            })

            // Live Search
             $("#search").on("keyup", function() {
                var search_term = $(this).val();
                $.ajax({
                    url : "ajax-livesearch.php",
                    type : "POST",
                    data : {search : search_term},
                    success : function(data){
                        $("#table-data").html(data);
                    }
                })
            })

        });
    </script>
</body>

</html>