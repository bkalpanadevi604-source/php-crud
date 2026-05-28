<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        delete($_POST['delete_id']);
    } else {
        insert($_POST);
    }

}else if(!empty($_GET['insert'])){
    edit($_GET, $_GET['insert']);

    }else if (!empty($_GET['id'])) {
    // Fetch user data for editing
    $conn = new mysqli("localhost", "root","","php_crud");
    if ($conn->connect_error) die("Failed: " . $conn->connect_error );
    $id = $_GET['id'];
    $sql = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        echo json_encode($user); // Return user data as JSON
    } else {
        echo json_encode(['error' => 'User not found']);
    }
    mysqli_close($conn);
    return;
} else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    insert($_GET);
}
    
print_r($_GET);
// insert($_GET);
listUsers();
?>
<html>
<head>
    <title>PHP CRUD</title>
</head>
<body>
    <h1>PHP CRUD Operations</h1>
    <form>
        <input type="text" name="name" placeholder="Name"> <br><br>
        <input type="email" name="email" placeholder="Email"> <br><br>
        <button id="insert" name= type="submit" value="">Insert</button>
    </form>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $("button[name='edit']").click(function() {
                var id = $(this).val();
                // You can use AJAX to fetch the user data and populate the form for editing
                console.log("Edit user with ID: " + id);
                $.ajax({
                    url: 'index.php', // This should be the URL to fetch user data
                    method: 'GET',
                    data: { id: id },
                    success: function(response) {
                        // Assuming response is a JSON object with user data
                        var user = JSON.parse(response);
                        $("input[name='name']").val(user.name);
                        $("input[name='email']").val(user.email);
                        $("#insert").val(user.id);
                    }
                });
            });

            $("button[name='delete']").click(function() {
                var id = $(this).val();
                // You can use AJAX to send a request to delete the user
                console.log("Delete user with ID: " + id);
                $.ajax({
                    url: 'index.php', // This should be the URL to handle deletion
                    method: 'POST',
                    data: { delete_id: id },
                    success: function(response) {
                        // Handle the response after deletion (e.g., refresh the user list)
                        console.log("User deleted with ID: " + id);
                        location.reload(); // Reload the page to see changes
                    }
                });
            });
        });
    </script>
</body>
</html>

<?php
function listUsers()
{
    $conn = new mysqli("localhost", "root","","php_crud");
if ($conn->connect_error) die("Failed: " . $conn->connect_error);
$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql); // This executes the query

// 4. Process results (if SELECT)
if (mysqli_num_rows($result) > 0) {
    echo "<table class='table'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>";
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>" . $row["id"] . "</td><td>" . $row["name"] . "</td><td>" . $row ["email"] . "</td><td><button type='submit' name='edit' id='edit' value=" . $row["id"] . ">Edit</button> | <button type='submit' name='delete' id='delete' value=" . $row["id"] . ">Delete</button></td></tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

// 5. Close connection
mysqli_close($conn);
}
function insert($data)
{
  // 1. Connect to the database
$conn = new mysqli("localhost", "root","","php_crud");
if ($conn->connect_error) die("Failed: " . $conn->connect_error);
if(empty($data['name']) || empty($data['email'])) {
    echo "No data to insert";
    return;
}

// 2. Prepare the statement with placeholders (?)
$sql = "INSERT INTO users (name, email) VALUES ('" . $data['name'] . "','" . $data['email'] . "')";
$result = mysqli_query($conn, $sql);

print_r($result);
 
}
function edit($data,$id)
{
    $conn = mysqli_connect("localhost", "root", "", "php_crud");

// Update query
if(empty($data['name']) || empty($data['email'])) {
    echo "No data to update";
    return;
}
$sql = "UPDATE users SET name='" . $data['name'] . "', email='" . $data['email'] . "' WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "Record updated successfully";
} else {
    echo "Error updating record: " . mysqli_error($conn);
}

mysqli_close($conn);


}
function delete($id)
{
    $conn = new mysqli("localhost", "root", "", "php_crud");
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "DELETE FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);

print_r($result);
}


// listUsers();
// insert(['name' => 'ammu', 'email' => 'kalpanaappu0303@gmail.com']);
// edit(['name' => 'appu', 'email' => 'appu0303@gmail.com'], 7);
//delete(6);