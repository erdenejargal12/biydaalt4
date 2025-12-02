<?php
$planets = [
    'delkhii' => [
        'title' => 'Дэлхий',
        'meta' => 'Амьдралтай, ус болон агаар бүхий гараг',
        'desc' => 'Дэлхий нь нарны системийн гурав дахь гараг бөгөөд хүний амьдралд тохиромжтой. 71% ус, 29% хуурай газраас бүрдэнэ.',
        'attr' => ['Диаметр: 12,742 км', 'Нарнаас зай: 149.6 сая км', 'Дагуул: 1 ширхэг'],
        'image' => 'image/delhii.jpg',
        'fact' => 'Дэлхий нь саран дагуултай цорын ганц дунд хэмжээний гараг юм.'
    ],
    'sugar' => [
        'title' => 'Сугар',
        'meta' => 'Нарны хамгийн ойр, хамгийн халуун гараг',
        'desc' => 'Сугар нь нарнаас хамгийн ойр байрладаг, гадаргын температур нь маш өндөр (≈430°C).',
        'attr' => ['Диаметр: 4,879 км', 'Нарнаас зай: 57.9 сая км', 'Дагуул: байхгүй'],
        'image' => 'image/sugar.jpg',
        'fact' => 'Сугарт нэг өдөр нь нэг жилээсээ урт байдаг.'
    ],
    'sanchir' => [
        'title' => 'Санчир',
        'meta' => 'Аварга гараг, гайхамшигт бүсэлхийтэй',
        'desc' => 'Санчир нь хийн аварга гараг бөгөөд хамгийн алдартай онцлог нь гоёмсог бүсэлхий юм. Энэ бүсэлхий нь мөс, чулууны жижиг хэсгүүдээс бүрддэг.',
        'attr' => ['Диаметр: 116,460 км', 'Нарнаас зай: 1.4 тэрбум км', 'Дагуул: 80+'],
        'image' => 'image/sanchir.jpg',
        'fact' => 'Санчирын нягт уснаас бага тул том усанд хийвэл хөвнө.'
    ]
];

$page = $_GET['planet'] ?? 'index';
?>
<!doctype html>
<html lang="mn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $page==='index'?'Гарагууд — Нүүр':$planets[$page]['title'].' — Гарагууд';?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{margin:0;font-family:"Segoe UI", Roboto, Arial, sans-serif;color:#fff;background:linear-gradient(180deg,#0d1117,#1c1f29);}
.navbar{background:#1f2937;}
.navbar .nav-link.active{background:#3b82f6;border-radius:5px;color:#fff !important;}
.navbar .nav-link:hover{color:#60a5fa !important;}
.card{border:none;border-radius:10px;margin-bottom:20px;overflow:hidden;position:relative;}
.planet-card{color:#fff;position:relative;background-size:cover;background-position:center;height:350px;margin-bottom:20px;}
.card-overlay{background: rgba(0,0,0,0.5);position:absolute;top:0;left:0;width:100%;height:100%;padding:20px;display:flex;flex-direction:column;justify-content:flex-end;}
.attr{padding:6px 10px;border-radius:6px;background: rgba(255,255,255,0.1);margin:3px 3px 0 0;display:inline-block;color:#e2e8f0;}
.meta{color:#aaa;font-size:13px;}
footer{background:#1f2937;padding:10px 0;text-align:center;}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark px-3 py-2">
  <a class="navbar-brand fw-bold" href="index.php">Гарагууд</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="mainNav">
    <ul class="navbar-nav ms-auto">
      <li class="nav-item">
        <a class="nav-link <?php echo $page==='index'?'active':'';?>" href="index.php">Нүүр</a>
      </li>
      <?php foreach($planets as $key=>$planet): ?>
      <li class="nav-item">
        <a class="nav-link <?php echo $page===$key?'active':'';?>" href="index.php?planet=<?php echo $key;?>">
          <?php echo $planet['title'];?>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>

    <!-- Админ товч – шинэ цонх нээнэ -->
    <a href="admin_login.php" target="_blank" class="btn btn-primary ms-3">
      Admin
    </a>
  </div>
</nav>

<div class="container my-5">
  <div class="row g-4">
    <div class="col-lg-8">
      <?php if($page==='index'): ?>
        <?php foreach($planets as $planet): ?>
        <div class="planet-card" style="background-image:url('<?php echo $planet['image'];?>');">
          <div class="card-overlay">
            <h3><?php echo $planet['title'];?></h3>
            <p class="meta"><?php echo $planet['meta'];?></p>
            <?php foreach($planet['attr'] as $a): ?>
            <span class="attr"><?php echo $a;?></span>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="planet-card" style="background-image:url('<?php echo $planets[$page]['image'];?>');">
          <div class="card-overlay">
            <h2><?php echo $planets[$page]['title'];?></h2>
            <p class="meta"><?php echo $planets[$page]['meta'];?></p>
            <p><?php echo $planets[$page]['desc'];?></p>
            <?php foreach($planets[$page]['attr'] as $a): ?>
            <span class="attr"><?php echo $a;?></span>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <aside class="col-lg-4">
      <div class="card p-3 mb-3" style="background:#334155;">
        <h5><?php echo $page==='index'?'Товч мэдээлэл':'Сонирхолтой баримт';?></h5>
        <p class="meta"><?php echo $page==='index'?'Цэснээс сонгоод тухайн гарагийн дэлгэрэнгүй мэдээллийг харна.':$planets[$page]['fact'];?></p>
      </div>
    </aside>
  </div>
</div>

<footer>
  ©2025 Гарагууд — Сургалтын төсөл
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>