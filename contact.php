<?php 
include "./includes/config.php";
include "./includes/header.php";

$alert = '';
$name = $email = $message = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    
    if(empty($name) || empty($email) || empty($message)){
        $alert = "<div class='alert alert-danger'>All fields are required ❌</div>";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $alert = "<div class='alert alert-danger'>Invalid email format ❌</div>";
    }
    else{

        $stmt = $conn->prepare("INSERT INTO messages (name,email,message) VALUES (?,?,?)");

        if($stmt->execute([$name, $email, $message])){
            $alert = "<div class='alert alert-success'>Message sent successfully ✅</div>";

           
            $name = $email = $message = '';
        }
        else{
            $alert = "<div class='alert alert-danger'>Something went wrong ❌</div>";
        }
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card shadow p-4">
                <h3 class="text-center mb-4">Contact Us</h3>

                <?php if(!empty($alert)) echo $alert; ?>

                <form method="POST" >

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name"
                        value="<?php echo $name; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email"
                        value="<?php echo $email; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" rows="5" required><?php echo $message; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Send Message
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

<?php 
include "./includes/footer.php";
?>