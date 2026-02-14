<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="/favicon.ico">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", serif;
            background: #444 url("https://streaming.nnsprod.com/images/bg_noir.jpg") repeat 0 0 scroll;
            background-repeat: repeat;
            display: flex;
            justify-content: start;
            align-items: center;
            flex-direction: column;
            height: 100vh;
            max-width:800px;
            margin: 0 auto;

            padding-left: 15px;
            padding-right: 15px;
        }
        .logo {
            max-height: 100px;
            display: block;
        }
        .enter-links {
            width:100%;
            
            display: flex;
            flex-direction: column;
            align-items: center;


            margin-bottom:16px;
        }
        @media (min-width: 576px) {
            .enter-links {
                flex-direction: row;
                justify-content: center;
                height: 250px;
            }
        }
        .enter-link {
            display: block;
            position:relative;
            font-size: 2rem;
            color: #9eeaf9;
            width: 180px;
            height: 240px;
            text-decoration:none;
        }
        .enter-link-overlay {
            position:absolute;
            inset: 0 0 0 0;
            background-color:#000000bd;
            transition: background-color 0.3s;
        }
        .enter-link-title {
            position: absolute;
            top: 50%;
            transform: translate(-50%, -50%);
            left: 50%;
            font-size: 1.5rem;
            text-transform: uppercase;
            font-weight: 600;
            color: rgb(255, 255, 255, 0.8);
            text-align:center;
            transition: color 0.3s;
        }
        .enter-link-img {
            display: block;
            max-width:100%;
            max-height:100%;
        }
        .enter-link:hover .enter-link-title {
            color: rgb(255, 255, 255, 1);
        }
        .enter-link:hover .enter-link-overlay {
            background-color:#00000078;
        }

        .enter-telegram {
            color: #848484;
            text-decoration:none;
            text-align:center;
        }
        .enter-telegram-link {
            color: #9eeaf9;
            text-decoration:none;
        }
        .advertisement {
            color: #fff;
            text-align: center;
        }
        .notice {
            color: #fff;
            text-align:center;
        }
    </style>
</head>

<body>
    <img src="https://i.ibb.co/SGNSXwf/fda63623-4f2b-40b5-a45a-452d9edaac37.png" alt="Logo Viewcity" class="logo">
    <p class="advertisement">Viewcity fait peau neuve et devient la plateforme de streaming la plus complète du marché !</p>
    <div class="enter-links">
        <a href="https://animes.hostinger.bz/HrCUdSVt" class="enter-link">
            <img src="https://i.ibb.co/v4pPfqWy/animes.jpg" class="enter-link-img"/>
            <span class="enter-link-overlay"></span>
            <span class="enter-link-title">Animés</span>
        </a>
        <a href="/series" class="enter-link">
            <img src="https://i.ibb.co/1Y9Jj5My/dessin-animes.jpg" class="enter-link-img"/>
            <span class="enter-link-overlay"></span>
            <span class="enter-link-title">Dessin Animés</span>
        </a>
        <a href="https://series.hostinger.bz/JVHLtWVr" class="enter-link">
            <img src="https://i.ibb.co/Y4zVpp3r/films-series.jpg" class="enter-link-img"/>
            <span class="enter-link-overlay"></span>
            <span class="enter-link-title">Films & Séries</span>
        </a>
    </div>
    <div class="enter-telegram">
        <span>Rejoignez-nous également sur notre groupe telegram pour des demandes particulières : </span><a href="https://t.me/+URtVLpTie2hiYzA0" class="enter-telegram-link">#viewcity</a>
    </div>
</body>
</html>
