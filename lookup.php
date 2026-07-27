<?php
include "config.php";

$result_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $input_hash = trim($_POST["hash"]);
    $input_hash = strtolower($input_hash);

    // Basic validation - MD5 hashes are 32 hex characters
    if (!preg_match("/^[a-f0-9]{32}$/", $input_hash)) {

        $result_message = "Invalid MD5 hash format. It must be 32 hexadecimal characters.";

    } else {

        $safe_hash = mysqli_real_escape_string($conn, $input_hash);
        $query = "SELECT plaintext FROM hash_table WHERE md5_hash = '$safe_hash'";
        $query_result = mysqli_query($conn, $query);

        if (mysqli_num_rows($query_result) > 0) {
            $row = mysqli_fetch_assoc($query_result);
            $result_message = "Match found. Plaintext: " . htmlspecialchars($row["plaintext"]);
        } else {
            $result_message = "No match found in the database for this hash.";
        }
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MD5 Hash Lookup - Result</title>
<style>
body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#f5f5f5;
    color:#000;
}
.container{
    width:90%;
    max-width:500px;
    margin:60px auto;
    background:#fff;
    border:1px solid #ccc;
    padding:20px;
}
h2{
    margin-top:0;
    text-align:center;
    border-bottom:1px solid #ccc;
    padding-bottom:10px;
}
.result{
    margin:15px 0;
    padding:12px;
    border:1px solid #ccc;
    background:#f9f9f9;
    word-wrap:break-word;
    font-size:15px;
}
a{
    display:inline-block;
    margin-top:10px;
    color:#000;
    text-decoration:underline;
    font-size:14px;
}
@media (max-width:600px){
    .container{
        width:95%;
        margin:30px auto;
        padding:15px;
    }
}
</style>
</head>
<body>
<div class="container">
    <h2>Lookup Result</h2>
    <div class="result"><?php echo $result_message; ?></div>
    <a href="index.html">&larr; Try another hash</a>
</div>
</body>
</html>
