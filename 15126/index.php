<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
include 'db_connect.php';

/* ===== ลบข้อมูล ===== */
if (isset($_POST['confirm_delete'])) {
    $id = $_POST['delete_id'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: index.php");
    exit;
}

/* ===== บันทึก เพิ่ม / แก้ไข ===== */
if (isset($_POST['save'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $sex = $_POST['sex'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $birthday = $_POST['birthday'];

    if ($id == "") {
        $conn->query("INSERT INTO users (name,sex,phone,email,birthday)
                      VALUES ('$name','$sex','$phone','$email','$birthday')");
    } else {
        $conn->query("UPDATE users SET
                        name='$name',
                        sex='$sex',
                        phone='$phone',
                        email='$email',
                        birthday='$birthday'
                      WHERE id=$id");
    }
    header("Location: index.php");
    exit;
}

/* ===== ดึงข้อมูลแก้ไข ===== */
$data = ['id'=>'','name'=>'','sex'=>'','phone'=>'','email'=>'','birthday'=>''];
$edit = false;

if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM users WHERE id=$id");
    $data = $res->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>CRUD Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="container mt-4">

<h3>จัดการข้อมูลผู้ใช้</h3>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#userModal">
➕ เพิ่มข้อมูล
</button>

<!-- ================= MODAL เพิ่ม/แก้ไข ================= -->
<div class="modal fade" id="userModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post">
      <div class="modal-content">

        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title"><?= $edit ? "แก้ไขข้อมูล" : "เพิ่มข้อมูล" ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id" value="<?= $data['id'] ?>">

          <label class="form-label">ชื่อ</label>
          <input type="text" name="name" class="form-control mb-2"
                 value="<?= $data['name'] ?>" required>

          <label class="form-label">เพศ</label>
          <div class="mb-2">
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="sex"
                     value="ชาย" <?= $data['sex']=="ชาย"?"checked":"" ?> required>
              <label class="form-check-label">ชาย</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="sex"
                     value="หญิง" <?= $data['sex']=="หญิง"?"checked":"" ?>>
              <label class="form-check-label">หญิง</label>
            </div>
          </div>

          <label class="form-label">โทรศัพท์</label>
          <input type="text" name="phone" class="form-control mb-2"
                 value="<?= $data['phone'] ?>">

          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control mb-2"
                 value="<?= $data['email'] ?>">

          <label class="form-label">วันเกิด</label>
          <input type="date" name="birthday" class="form-control"
                 value="<?= $data['birthday'] ?>">
        </div>

        <div class="modal-footer">
          <button type="submit" name="save" class="btn btn-success">💾 บันทึก</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        </div>

      </div>
    </form>
  </div>
</div>

<?php if ($edit): ?>
<script>
new bootstrap.Modal(document.getElementById('userModal')).show();
</script>
<?php endif; ?>

<hr>

<h4>รายการข้อมูล</h4>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
  <th>ID</th>
  <th>ชื่อ</th>
  <th>เพศ</th>
  <th>โทร</th>
  <th>Email</th>
  <th>วันเกิด</th>
  <th>จัดการ</th>
</tr>
</thead>

<tbody>
<?php
$result = $conn->query("SELECT * FROM users");
while ($row = $result->fetch_assoc()):
?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['name'] ?></td>
  <td><?= $row['sex'] ?></td>
  <td><?= $row['phone'] ?></td>
  <td><?= $row['email'] ?></td>
  <td><?= $row['birthday'] ?></td>
  <td>
    <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
    <button class="btn btn-danger btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#deleteModal<?= $row['id'] ?>">
      ลบ
    </button>
  </td>
</tr>

<!-- ===== MODAL ยืนยันลบ ===== -->
<div class="modal fade" id="deleteModal<?= $row['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">ยืนยันการลบ</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          ต้องการลบข้อมูลของ <strong><?= $row['name'] ?></strong> ใช่หรือไม่?
          <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
        </div>

        <div class="modal-footer">
          <button type="submit" name="confirm_delete" class="btn btn-danger">ยืนยัน</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php endwhile; ?>
</tbody>
</table>

</body>
</html>
