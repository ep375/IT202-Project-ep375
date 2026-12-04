<?php
require_once("connection9.php");

// Retrieve all current names in database CHAT table
$names = [];
$query = "SELECT NAME FROM CHAT ORDER BY NAME ASC";
$result = mysqli_query($db, $query);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $names[] = $row['NAME'];
    }
}
mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IT202 AJAX Chat Application</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 650px;
            margin: 25px auto;
            background-color: #f4f4f4;
        }
        .box {
            border: 2px solid #555;
            padding: 15px 20px;
            margin-bottom: 18px;
            border-radius: 4px;
        }
        .top-box {
            background-color: #d9edf7;
            text-align: center;
        }
        .middle-box {
            background-color: #dff0d8;
        }
        .bottom-box {
            background-color: #fcf8e3;
        }
        .box-title {
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
            font-size: 14px;
            color: #333;
        }
        .row {
            margin-bottom: 10px;
        }
        label {
            display: inline-block;
            width: 170px;
            font-weight: bold;
        }
        input[type="text"], input[type="password"] {
            padding: 6px;
            width: 220px;
        }
        textarea {
            width: 100%;
            height: 80px;
            margin-top: 6px;
            padding: 8px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        button {
            padding: 7px 18px;
            font-weight: bold;
            cursor: pointer;
            margin-left: 10px;
        }
        #warningSpan {
            display: block;
            margin-top: 8px;
            color: #c9302c;
            font-weight: bold;
            min-height: 20px;
        }
    </style>
</head>
<body>

    <!-- LIST CURRENT NAMES -->
    <div class="box top-box">
        <div class="box-title">List Current Names in Database CHAT Table</div>
        <div>
            <?php echo !empty($names) ? htmlspecialchars(implode(" | ", $names)) : "No users found."; ?>
        </div>
    </div>

    <!-- ENTER NAME/PASSWORD & CONTENT-->
    <div class="box middle-box">
        <div class="box-title">Enter Your Name / Password &amp; Type Message</div>
        <div class="row">
            <label for="senderName">Your Name:</label>
            <input type="text" id="senderName" placeholder="e.g., joe1">
        </div>
        <div class="row">
            <label for="senderPass">Your Password:</label>
            <input type="password" id="senderPass" placeholder="e.g., 007">
        </div>
        <div class="row">
            <label for="chatInput">Content Transmitted as Typed:</label>
            <textarea id="chatInput" onkeyup="sendChat()" placeholder="Start typing here..."></textarea>
        </div>
        <span id="warningSpan"></span>
    </div>

    <!-- ENTER VALID NAME & RETRIEVE CHAT WHEN LISTEN IS CLICKED -->
    <div class="box bottom-box">
        <div class="box-title">Enter Valid Name &amp; Retrieve Chat on Listen Click</div>
        <div class="row">
            <label for="listenName">Name to Listen To:</label>
            <input type="text" id="listenName" placeholder="e.g., moe2">
            <button type="button" onclick="listenChat()">Listen</button>
        </div>
        <div class="row">
            <label for="retrievedChat">Retrieved Content:</label>
            <textarea id="retrievedChat" readonly placeholder="Click Listen to retrieve their chat..."></textarea>
        </div>
    </div>

    <script>
        // 1st Group of AJAX Functions (http1): Push typed content on KEYUP
        function sendChat() {
            var http1 = new XMLHttpRequest();
            var name = encodeURIComponent(document.getElementById("senderName").value);
            var pass = encodeURIComponent(document.getElementById("senderPass").value);
            var content = encodeURIComponent(document.getElementById("chatInput").value);

            http1.onreadystatechange = function() {
                if (http1.readyState === 4 && http1.status === 200) {
                    document.getElementById("warningSpan").innerHTML = http1.responseText;
                }
            };

            http1.open("POST", "update_chat.php", true);
            http1.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            http1.send("name=" + name + "&password=" + pass + "&content=" + content);
        }

        // 2nd Group of AJAX Functions (http2): Pull chat content on LISTEN CLICK
        function listenChat() {
            var http2 = new XMLHttpRequest();
            var listenName = encodeURIComponent(document.getElementById("listenName").value);

            http2.onreadystatechange = function() {
                if (http2.readyState === 4 && http2.status === 200) {
                    document.getElementById("retrievedChat").value = http2.responseText;
                }
            };

            http2.open("GET", "get_chat.php?name=" + listenName, true);
            http2.send();
        }
    </script>

</body>
</html>