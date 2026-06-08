<?php

class LayoutView
{
    public static function head($title = "Iskolai nyilvántartó rendszer")
    {
        echo <<<HTML
        <!DOCTYPE html>
        <html lang="hu">
        <head>
            <meta charset="UTF-8">
            <title>{$title}</title>
        </head>
        <body>
        HTML;
    }

    public static function menu()
    {
        echo <<<HTML
        <nav style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <a href="index.php?view=home">Kezdőlap</a> |
                <a href="index.php?view=lists">Listák</a> |
                <a href="index.php?view=maintenance">Karbantartás</a>
            </div>
            <div>
                <a href="index.php?action=loginForm">Bejelentkezés</a> |
                <a href="index.php?action=registerForm">Regisztráció</a>
            </div>
        </nav>
        <hr>
        HTML;
    }

    public static function footer()
    {
        echo <<<HTML
        <hr>
        <footer>
            <p>Iskolai nyilvántartó rendszer <br> Povázson András v10 &copy; 2026</p>
        </footer>
        </body>
        </html>
        HTML;
    }
}
