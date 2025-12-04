<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
</head>

<body>
  <?php

  include __DIR__ . '/../controllers/singleUpdate.php';
  ?>
  <label for="name">
    <input type="text" name="name" value=<?php echo $data['name'] ?? '' ?>>
  </label>
  <label for="name">
    <input type="text" name="email" value=<?php echo $data['email'] ?? '' ?> />
  </label>
  <label for="name">
    <input type="text" name="role" value=<?php echo $data['role'] ?? '' ?> />
  </label>

</body>
<script>
  const urlParams = new URLSearchParams(window.location.search);
  const success = urlParams.get('success');

  if (success) {
    function openUpdateForm(data) {
      document.getElementByNames("update_id").value = data.id;
      document.getElementById("first_name").value = data.first_name;
      document.getElementById("middle_name").value = data.middle_name;
      document.getElementById("last_name").value = data.last_name;
      document.getElementById("address").value = data.address;
      document.getElementById("email").value = data.email;
      document.getElementById("mobile").value = data.mobile;
      document.getElementById("qualification").value = data.qualification;

      if (data.gender === "Male") document.getElementById("g_male").checked = true;
      else document.getElementById("g_female").checked = true;

      document.getElementById("updateModal").style.display = "flex";
    }

    function closeUpdateForm() {
      document.getElementById("updateModal").style.display = "none";
    }
  }
</script>

</html>