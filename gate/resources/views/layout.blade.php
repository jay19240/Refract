<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="/favicon.ico">
  <title>~~~~ViewCity~~~~ - Dessins animés</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", "Liberation Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
      font-weight: 400;
      font-size: 14px;
      background-repeat: repeat;
      margin: 0 auto;
      background: rgb(23, 23, 23);
    }

    .container {
      max-width: 1140px;
      padding-right: 15px;
      padding-left: 15px;
      margin-right: auto;
      margin-left: auto;
    }

    @media (min-width: 768px) {
      .container {
        max-width: 720px;
      }
    }

    @media (min-width: 576px) {
      .container {
        max-width: 540px;
      }
    }

    @media (min-width: 768px) {
      .container {
        max-width: 720px;
      }
    }

    @media (min-width: 576px) {
      .container {
        max-width: 540px;
      }
    }

    @media (min-width: 992px) {
      .container {
        max-width: 1110px;
      }
    }

    .header {
      margin-bottom: 30px;
    }

    /* NAVIGATION */
    /************ */
    .navigation {
      background: #444 url(https://streaming.nnsprod.com/images/bg_noir.jpg) repeat 0 0 scroll;
      border-bottom: 1px solid #ebebeb;
      max-width: 100%;
      display: block;
      overflow: hidden;
    }

    .navigation-wrap {
      display: flex;
      align-items: center;
      padding: 5px 0;
      overflow-x: auto;
    }

    .navigation-wrap-branding {
      display: none;
      flex: 1;
    }

    .navigation-wrap-branding-logo {
      display: inline-block;
      vertical-align: sub;
    }

    .navigation-wrap-branding-logo-img {
      max-height: 60px;
    }

    .navigation-wrap-menu {
      display: flex;
      list-style: none;
      margin: 0;
      padding:0;
    }

    .navigation-wrap-menu-item {
      position: relative;
    }

    .navigation-wrap-menu-item-link {
      display: block;
      background: transparent;
      color: #fff;
      font-weight: 600;
      padding: 13px 20px;
      text-decoration: none;
    }

    .navigation-wrap-menu-item-link:before {
      content: "";
      height: 2px;
      width: 0%;
      background: rgba(255, 255, 255, 0.5);
      display: block;
      position: absolute;
      bottom: 6px;
      left: 50%;
      transform: translateX(-50%);
      -webkit-transition: all 0.3s;
      -moz-transition: all 0.3s;
      -o-transition: all 0.3s;
      transition: all 0.3s;
    }

    .navigation-wrap-menu-item:hover .navigation-wrap-menu-item-link:before {
      width: 50%;
    }

    @media (min-width: 768px) {
      .navigation-wrap-branding {
        display:block;
      }
    }

    /* SUBNAV */
    /******** */
    .subnav {
      display: block;
      background-color: #000;
      border-bottom: 1px solid #ebebeb;
      margin-bottom: 40px;
    }
    .subnav-wrap {
      padding: 7px 0 6px;
      position: relative;
      margin-left: -15px;
      margin-right: -15px;
      overflow-x: auto;
    }
    .subnav-wrap-menu {
      display: flex;
      flex-wrap: wrap;
      width: 100%;
      margin:0;
      padding:0;
    }
    .subnav-wrap-menu-item {
      opacity: 1;
      visibility: visible;
    }
    .subnav-wrap-menu-item-link {
      font-weight: 600;
      color: #666;
      text-transform: uppercase;
      text-decoration:none;
      padding: 13px;
      display: block;
      transition: color 200ms ease, background-color 200ms ease;
    }
    .subnav-wrap-menu-item.active .subnav-wrap-menu-item-link,
    .subnav-wrap-menu-item:hover .subnav-wrap-menu-item-link {
      color: #fff;
    }

    @media (max-width: 768px) {
      .subnav-wrap-menu-item-link {
        padding: 5px 15px;
      }
    }
    @media (max-width: 768px) {
      .site-header .c-sub-header-nav .c-sub-nav_wrap .sub-nav_content {
        width: 100%;
      }
    }
    @media (max-width: 992px) {
      .site-header .c-sub-header-nav .c-sub-nav_wrap .sub-nav_content {
        width: 80%;
      }
    }

    /* MOV */
    /***** */
    .mov {
      float: none;
      width: auto;
      margin: 0;
      border: 0;
      padding: 0;
      height: auto;
      display: flex;
      margin-bottom: 20px;
      position:relative;
    }
    .mov-cover {
      width: 100px;
      min-width: 100px;
      max-width: 100px;
      height: auto;
      margin-right: 20px;
      overflow: hidden;
      position: relative;
      background-color: #ccc;
    }
    .mov-cover-img {
      display: block;
      width: 100px;
      min-width: 100px;
      max-width: 100px;
      transition: transform 0.5s, filter 0.5s;
    }
    .mov-cover-img:hover {
      transform: scale(1.1);
      zoom: 1;
      filter: brightness(0.7);
    }
    .mov-m {
      top: 10px;
      left: 10px;
      right: auto;
      background: #d90000;
      color: #fff;
      padding: 0 8px;
      line-height: 25px;
      height: 25px;
      font-size: 11px;
      position: absolute;
      border-radius: 5px;
    }
    .mov-t {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      text-decoration: none;
      display: block;
      text-align: center;
      color: #ebebeb;
      font-weight: 600;
      line-height: 1.2;
      margin-bottom: .5rem;
      font-size: 16px;
      transition: color 200ms ease, background-color 200ms ease;
    }
    .mov-t:hover {
      color: #7289da;
    }

    /* SERIE TITLE */
    /************* */
    .serieTitle {
      display: block;
      font-size: 20px;
      font-weight: normal;
      text-align: center;
      color: #fff;
      margin-bottom: 20px;
    }

    /* BLOC-EP */
    /********* */
    .blocEP {
      margin-top: 20px;
      margin-bottom:60px; 
    }
    .blocEP-title {
      display: block;
      font-weight: 700;
      color: #fff;
      font-size: 17px;
      background: #343434;
      padding: 5px;
      letter-spacing: 1px;
      text-align:center;
    }
    .blocEP-list {
      list-style: none;
      margin:0;
      padding:0;
      text-align:center;
    }
    .blocEP-list-item {
      background: #343434d4;
      margin-top: 1px;
      cursor: pointer;
    }
    .blocEP-list-item-link {
      color: #fff;
      text-decoration:none;
      display: block;
    }
    .blocEP-list-item.active, .blocEP-list-item:hover,
    .blocEP-list-item.active .blocEP-list-item-link, .blocEP-list-item:hover .blocEP-list-item-link {
      background-color: #9eeaf9;
      color: #000;
    }

    /* PAGINATION */
    /************ */
    .pagination {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: end;
      margin-bottom: 60px;
    }
    .pagination > li {
      text-decoration: none;
      border: 1px solid #BFBFBF;
      padding: 3px 5px;
      margin: 2px;
      font-weight: 600;
      color: #888888;
    }
    .pagination > li > a {
      color: #888888;
      text-decoration: none;
    }
    .pagination > li.active {
      background-color: #f3f3f3;
      color: #000;
    }

    /* FOOTER */
    /******** */
    .footer {
      border-top: 3px solid #ebebeb;
      padding: 60px 0px 55px 0px;
      text-align: center;
      font-size: 12px;
      color: #888888;
    }

    /* SEARCH INPUT */
    /************** */
    .searchInput {
      display: block;
      position:relative;
      line-height: 60px;
      font-weight: 300;
      width: 100%;
      border-radius: 10px 10px 10px 10px;
      font-size: 13px;
      padding: 10px 20px 10px 15px;
      margin: 0px;
      height: 44px;
      background-color: #343434;
      color: #fff;
      box-sizing: border-box;
    }
    .searchInput, .searchInput:focus {
      border:0;
      outline: none;
    }
    .searchInput::placeholder {
      color:rgba(255, 255, 255, 0.75);
    }
  </style>
</head>

<body>
  <header class="header">
    <div class="navigation">
      <div class="container">
        <div class="navigation-wrap">
          <div class="navigation-wrap-branding">
            <a class="navigation-wrap-branding-logo" href="https://viewcity.watch/" title="Viewcity">
              <img class="navigation-wrap-branding-logo-img" src="https://i.ibb.co/SGNSXwf/fda63623-4f2b-40b5-a45a-452d9edaac37.png" alt="Viewcity">
            </a>
          </div>
          <ul class="navigation-wrap-menu">
            <li class="navigation-wrap-menu-item">
              <a class="navigation-wrap-menu-item-link" href="https://viewcity.watch/">ACCUEIL</a>
            </li>
            <li class="navigation-wrap-menu-item">
              <a class="navigation-wrap-menu-item-link" href="https://animes.hostinger.bz/">ANIMES</a>
            </li>
            <li class="navigation-wrap-menu-item">
              <a class="navigation-wrap-menu-item-link" href="/series">DESSIN ANIMES</a>
            </li>
            <li class="navigation-wrap-menu-item">
              <a class="navigation-wrap-menu-item-link" href="https://series.hostinger.bz/film-en-streaming/">FILMS</a>
            </li>
            <li class="navigation-wrap-menu-item">
              <a class="navigation-wrap-menu-item-link" href="https://series.hostinger.bz/serie-en-streaming/">SERIES</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="subnav">
      <div class="container">
        <div class="subnav-wrap">
          <ul class="subnav-wrap-menu">
            <li class="subnav-wrap-menu-item @isset($minAge) {{ $minAge == 0 ? 'active' : '' }} @endisset"><a class="subnav-wrap-menu-item-link" href="/series?minAge=0">0+</a></li>
            <li class="subnav-wrap-menu-item @isset($minAge) {{ $minAge == 6 ? 'active' : '' }} @endisset"><a class="subnav-wrap-menu-item-link" href="/series?minAge=6">6+</a></li>
            <li class="subnav-wrap-menu-item @isset($minAge) {{ $minAge == 9 ? 'active' : '' }} @endisset"><a class="subnav-wrap-menu-item-link" href="/series?minAge=9">9+</a></li>
            <li class="subnav-wrap-menu-item @isset($minAge) {{ $minAge == 12 ? 'active' : '' }} @endisset"><a class="subnav-wrap-menu-item-link" href="/series?minAge=12">12+</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="container">
      <input class="searchInput" name="story" placeholder="Rechercher un dessin animé" type="text" autocomplete="off">
    </div>
  </header>
  @yield('content')
  <footer>
    <div class="footer">
      <div class="copyright">
        <span>Regarder gratuitement vos films, animés et séries sur VIEWCITY</span>
      </div>
    </div>
  </footer>
</body>

</html>