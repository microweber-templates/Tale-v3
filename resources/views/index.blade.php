<?php

/*

type: layout
content_type: static
name: Home
position: 2
description: Home layout

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tale — Travel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/tale.css') }}?v=2">
</head>
<body class="Tale">
    <header class="tale-topbar">
        <div class="tale-wrap tale-topbar-inner">
            <div class="tale-logo">
                <module type="logo" id="site-logo"/>
            </div>
            <button class="tale-nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="main-menu">
                <span></span><span></span><span></span>
            </button>
            <nav class="tale-nav" id="main-menu" aria-label="Primary">
                <module type="menu"/>
            </nav>
        </div>
    </header>

    <section class="tale-hero" style="background-image:url('{{ template_asset('img/home.jpg') }}?v=2')">
        <div class="tale-hero-inner">
            <h1 class="edit element tale-masthead" id="master-header" field="logo-top" rel="global">
                <a href="{{ site_url() }}">
                    <span>Pana Travel</span>
                    <small>Start your trip today</small>
                </a>
            </h1>
        </div>
    </section>

    <main class="tale-main">
        <div class="tale-wrap">
            <div class="tale-box">
                <div class="edit" field="content" rel="content">
                    <div class="tale-quote">
                        <h2>Popular destinations</h2>
                        <hr>
                    </div>

                    <div class="tale-products">
                        <module type="shop/products" limit="3" hide-paging="true" data-show="thumbnail,title,add_to_cart,price"/>
                    </div>

                    <div class="tale-quote">
                        <h2>About us</h2>
                        <hr>
                        <p>
                            We craft unforgettable journeys to the world's most loved places. From sun-soaked
                            coastlines to quiet mountain villages, every trip is planned with care so you can
                            travel light and make the most of every moment.
                        </p>
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="tale-footer">
        <div class="tale-wrap tale-footer-inner">
            <div class="edit tale-copy" field="footer-left" rel="global">
                <p class="element">Copyright &copy; All rights reserved</p>
            </div>
            <div class="tale-powered">
                <a href="https://microweber.com/" title="Create free Website &amp; Online Shop">Create Website</a>
                with <a href="https://microweber.com" target="_blank" rel="noopener" title="Microweber CMS">Microweber</a>
            </div>
        </div>
    </footer>

    <script>
    (function () {
        var toggle = document.querySelector('.tale-nav-toggle');
        var nav = document.getElementById('main-menu');
        if (!toggle || !nav) {
            return;
        }
        toggle.addEventListener('click', function () {
            var open = document.body.classList.toggle('tale-menu-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        nav.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                document.body.classList.remove('tale-menu-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.body.classList.remove('tale-menu-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    })();
    </script>
</body>
</html>
