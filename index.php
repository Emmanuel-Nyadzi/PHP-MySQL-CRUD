<?php 
include "header.php";
include "cfg/dbconnect.php";


$sql = "select * from users";
$stmt = $connect->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>

<body>
<div class="container">
    <h1>PHP CRUD - Users List(READ)</h1>
    <a class="btn btn-primary mb-3" href="add_user.php">Add User(+)</a>
    <?php if(isset($_SESSION['succ_msg'])){?>
        <div class="alert alert-success">
            <?= $_SESSION['succ_msg']?>
        </div>
    <?php
    unset($_SESSION['succ_msg']);    
    }
    ?>
<div class="table-responsive">
    <table class="table table-primary">
        <thead class="table-dark">
            <tr>
                <th scope="col">id</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Address</th>
                <th scope="col">Action</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if($result->num_rows > 0){
            foreach($result as $row){ $name = $row['name'];?>
             <tr class="">
                <td scope="row"><?php echo $row['id']?></td>
                <td><?php echo $row['name']?></td>
                <td><?php echo $row['email']?></td>
                <td><?php echo $row['address']?></td>
                <td>
                    <a class="btn btn-primary" href="Update_User.php?id=<?= $row['id']?>">Update</a>
                </td>
                <td>
                    <a class="btn btn-danger" onclick = "return confirm('Are you sure you want to delete <?php echo $name ?>?')" href="Delete_User.php?id=<?= $row['id']?>">Delete</a>
                </td>
            </tr>
            <?php
                }
            }
            else{?>
                <tr>
                 <td colspan="6">No User to display</td>
                </tr>
                <?php
            }
            ?>
            
        </tbody>
    </table>
</div>
</div>
</body>
