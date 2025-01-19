<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>صفحه اصلی</title>
  <link rel="stylesheet" href="css/nav-style.css">
  <link rel="stylesheet" href="css/icon-style.css">
  <link rel="stylesheet" href="css/carousel.css">
  <link rel="stylesheet" href="css/all.css">
  <?php include 'phpcode/header.php'; ?>
</head>

<body>
  <header id="header"></header>

  <main style="height: 12em;">
    <div class="listar-search-categories listar-categories-fixed-bottom">
      <!-- تولید دینامیک دسته‌ها -->
      <?php
      $categories = [
        [
          "link" => "forms/travel.html",
          "color" => "rgb(121,50,209)",
          "icon" => "fa-archway",
          "name" => "برنامه گردشگری"
        ],
        [
          "link" => "#",
          "color" => "rgb(38,100,201)",
          "icon" => "fa-utensils",
          "name" => "غذاهای سنتی"
        ],
        [
          "link" => "#",
          "color" => "rgb(178,39,99)",
          "icon" => "fa-ticket",
          "name" => "بلیط و تیکت"
        ],
        [
          "link" => "#",
          "color" => "rgb(83,132,55)",
          "icon" => "fa-tents",
          "name" => "تورهای مجموعه"
        ],
        [
          "link" => "#",
          "color" => "rgb(121,50,209)",
          "icon" => "fa-archway",
          "name" => "برنامه گردشگری"
        ],
        [
          "link" => "#",
          "color" => "rgb(38,100,201)",
          "icon" => "fa-utensils",
          "name" => "غذاهای سنتی"
        ],
        [
          "link" => "#",
          "color" => "rgb(178,39,99)",
          "icon" => "fa-ticket",
          "name" => "بلیط و تیکت"
        ],
        [
          "link" => "#",
          "color" => "rgb(83,132,55)",
          "icon" => "fa-tents",
          "name" => "تورهای مجموعه"
        ]
      ];

      foreach ($categories as $category) {
        echo '
        <div class="listar-listing-categories">
          <a href="' . $category["link"] . '">
            <div>
              <div class="listar-category-icon-wrapper">
                <div class="listar-category-icon-box" style="background-color: ' . $category["color"] . ';"></div>
                <span class="fa-solid ' . $category["icon"] . '"></span>
              </div>
              <div class="listar-header-category-name">' . $category["name"] . '</div>
            </div>
          </a>
        </div>';
      }
      ?>
    </div>
  </main>

  <div class="itemtour1">
    <div class="itemtour" style="background-image: url('img/TawheedTunnel.jpg')">
      <div class="overlay-text">تور های ویژه</div>
      <div class="overlay-text1">برای مشاهده کلیک کنید</div>
    </div>
  </div>

  <div class="carousel">
    <div class="carousel-inner">
      <!-- کارت‌ها اینجا توسط جاوااسکریپت اضافه می‌شوند -->
    </div>
    <button class="carousel-control prev">&larr;</button>
    <button class="carousel-control next">&rarr;</button>
  </div>

  <footer>
    <?php include 'phpcode/navbar.php'; ?>
    <script src="script.js"></script>
  </footer>
</body>

</html>