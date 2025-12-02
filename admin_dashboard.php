<?php
session_start();
require_once 'db.php';

// Нэвтрээгүй бол login руу буцаана
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slug  = trim($_POST['slug'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $meta  = trim($_POST['meta'] ?? '');
    $descr = trim($_POST['descr'] ?? '');
    $attr1 = trim($_POST['attr1'] ?? '');
    $attr2 = trim($_POST['attr2'] ?? '');
    $attr3 = trim($_POST['attr3'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $fact  = trim($_POST['fact'] ?? '');

    if ($slug === '' || $title === '') {
        $error = 'Slug болон гаригийн нэрийг заавал бөглөнө үү.';
    } else {
        $stmt = $conn->prepare("
            INSERT INTO garag (slug, title, meta, descr, attr1, attr2, attr3, image, fact)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "sssssssss",
            $slug, $title, $meta, $descr, $attr1, $attr2, $attr3, $image, $fact
        );

        if ($stmt->execute()) {
            $success = 'Шинэ гариг амжилттай бүртгэлээ!';
        } else {
            $error = 'Алдаа гарлаа: ' . $conn->error;
        }

        $stmt->close();
    }
}

// Сүүлд бүртгэсэн 10 гаригийг харах
$result = $conn->query("SELECT id, slug, title, created_at FROM garag ORDER BY id DESC LIMIT 10");
?>
<!doctype html>
<html lang="mn">
<head>
  <meta charset="utf-8">
  <title>Admin – Гараг бүртгэх</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">🪐 Admin – Шинэ гариг бүртгэх</h1>
    <div>
      <span class="me-2">Сайн байна уу,
        <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
      </span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>

  <?php if ($success): ?>
    <div class="alert alert-success py-2"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <div class="card mb-4">
    <div class="card-body bg-secondary">
      <h2 class="h5 mb-3">Шинэ гариг нэмэх</h2>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Slug (key)</label>
          <input type="text" name="slug" class="form-control" placeholder="delkhii, sugar, sanchir..." required>
          <div class="form-text text-light">
            Энэ slug-ийг дараа нь <code>?planet=delkhii</code> гэх мэт линкэнд ашиглаж болно.
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Гаригийн нэр (title)</label>
          <input type="text" name="title" class="form-control" placeholder="Дэлхий" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Meta (богино тайлбар)</label>
          <input type="text" name="meta" class="form-control" placeholder="Амьдралтай, ус болон агаар бүхий гараг">
        </div>

        <div class="mb-3">
          <label class="form-label">Урт тайлбар (description)</label>
          <textarea name="descr" class="form-control" rows="3"
                    placeholder="Дэлхий нь нарны системийн гурав дахь гараг бөгөөд..."></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Атрибут 1</label>
          <input type="text" name="attr1" class="form-control" placeholder="Диаметр: 12,742 км">
        </div>

        <div class="mb-3">
          <label class="form-label">Атрибут 2</label>
          <input type="text" name="attr2" class="form-control" placeholder="Нарнаас зай: 149.6 сая км">
        </div>

        <div class="mb-3">
          <label class="form-label">Атрибут 3</label>
          <input type="text" name="attr3" class="form-control" placeholder="Дагуул: 1 ширхэг">
        </div>

        <div class="mb-3">
          <label class="form-label">Зургийн файл нэр</label>
          <input type="text" name="image" class="form-control" placeholder="delhii.jpg">
          <div class="form-text text-light">
            Зураг чинь <code>image/</code> хавтас дотор байрлана (жишээ: <code>image/delhii.jpg</code>).
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Сонирхолтой баримт (fact)</label>
          <textarea name="fact" class="form-control" rows="2"
                    placeholder="Дэлхий нь саран дагуултай цорын ганц дунд хэмжээний гараг юм."></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Гариг бүртгэх</button>
      </form>
    </div>
  </div>

  <h2 class="h5 mb-2">Сүүлд бүртгэсэн гаргууд</h2>
  <div class="card">
    <div class="card-body p-0 bg-secondary">
      <table class="table table-dark table-striped mb-0">
        <thead>
        <tr>
          <th>#</th>
          <th>Slug</th>
          <th>Нэр</th>
          <th>Огноо</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['slug']); ?></td>
              <td><?php echo htmlspecialchars($row['title']); ?></td>
              <td><?php echo $row['created_at']; ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="text-center py-3">Одоогоор гариг бүртгээгүй байна.</td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
</body>
</html>