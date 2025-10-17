<?php
include "header.php";
include "cfg/dbconnect.php";
$error_flag = false;
$name_error = $email_error = $address_error = "";
$name = $email = $address = "";

if (isset($_POST['submit'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

if (empty($name)){
    $name_error = "Please Enter your name";
    $error_flag = true;
}
if (empty($email)){
    $email_error = "Please Enter your email";
    $error_flag = true;
}
if (empty($address)){
    $address_error = "Please Enter your address";
    $error_flag = true;
}
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $email_error = "Email format is not valid";
    $error_flag = true;
}
else{
    $sql = "select * from users where email = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0){
        $email_error = "Email Already Exists";
        $error_flag = true;
    }
}
if(!$error_flag){
    $sql = "insert into users(name, email, address)
    values(?,?,?)";
try{$stmt = $connect->prepare($sql);
    $stmt->bind_param('sss', $name, $email, $address);
    $stmt->execute();
    $_SESSION['succ_msg'] = "User added Successfully";
    header("location:index.php");
}
catch(Exception $e){
    $err_msg = $e->getmessage();
}
}
    
}


?>
<body>
    <div class="container">
        <h1>PHP CRUD-Add User(CREATE)</h1>
        <?php if(!empty($err_msg)){?>
            <div class="alert alert-danger">
                <?= $err_msg?>
            </div>
        <?php
        }
        ?>
        <form action="" method="post">
            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Name</label>
                <input
                    type="text"
                    class="form-control"
                    name="name"
                    id="name"
                    placeholder="Enter Name"
                    value = "<?= $name ?>"
                />
                <div class="text-danger"><?php echo $name_error?></div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email</label>
                <input
                    type="text"
                    class="form-control"
                    name="email"
                    id="email"
                    placeholder="Enter Email"
                    value = "<?= $email ?>"
                />
                <div class="text-danger"><?php echo $email_error?></div>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label fw-bold">Address</label>
                <textarea class="form-control" name="address" id="address" rows="3" placeholder="Enter address"><?= $address ?></textarea>
            </div>
            <div class="text-danger"><?php echo $address_error?></div>
            
            <button
                type="submit"
                class="btn btn-primary"
                name="submit">
                Submit
            </button>
            <a class="btn btn-danger" href="index.php">Cancel</a>
            
        </form>
    </div>
    
</body>
</html>