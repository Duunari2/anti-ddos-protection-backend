Hi <?php echo htmlspecialchars($_POST['name']); ?>.
You are <?php echo (int) $_POST['age']; ?> years old.

<?php

$email = test_input($_POST["name"]);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $emailErr = "You did pass the test, redirecting now.. wait a moment..";
}
else
{
echo "Is this correct test?";
}

?>
