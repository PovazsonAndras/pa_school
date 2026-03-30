<?php

class ClassView
{
    public static function list($classes)
    {
        echo <<<HTML
            <h1>Osztályok</h1>

            <p><a href="index.php?view=add-class">Új osztály hozzáadása</a></p>

            <table border="1" cellpadding="5">
                <tr>
                    <th>ID</th>
                    <th>Év</th>
                    <th>Évfolyam</th>
                    <th>Osztály</th>
                    <th>Műveletek</th>
                </tr>
        HTML;

        foreach ($classes as $class) {
            $id = $class['id'];
            $year = htmlspecialchars($class['year'], ENT_QUOTES, 'UTF-8');
            $grade = htmlspecialchars($class['grade'], ENT_QUOTES, 'UTF-8');
            $letter = htmlspecialchars($class['letter'], ENT_QUOTES, 'UTF-8');

            echo <<<HTML
                <tr>
                    <td>{$id}</td>
                    <td>{$year}</td>
                    <td>{$grade}</td>
                    <td>{$letter}</td>
                    <td>
                        <a href="index.php?view=edit-class&id={$id}">Módosítás</a> |
                        <a href="index.php?view=classes&delete={$id}"
                           onclick="return confirm('Biztos törlöd?')">Törlés</a>
                    </td>
                </tr>
            HTML;
        }

        echo "</table>";
    }

    public static function addForm()
    {
        echo <<<HTML
            <h1>Új osztály hozzáadása</h1>

            <form method="post" action="index.php?view=classes">
                <label>Év:</label><br>
                <input type="text" name="year"><br><br>
                <label>Évfolyam:</label><br>
                <input type="text" name="grade"><br><br>
                <label>Osztály:</label><br>
                <input type="text" name="letter"><br><br>

                <button type="submit" name="add-class">Hozzáadás</button>
                <a href="index.php?view=classes">Mégse</a>
            </form>
        HTML;
    }

    public static function editForm($class)
    {
        $id = $class['id'];
        $year = htmlspecialchars($class['year'], ENT_QUOTES, 'UTF-8');
        $grade = htmlspecialchars($class['grade'], ENT_QUOTES, 'UTF-8');
        $letter = htmlspecialchars($class['letter'], ENT_QUOTES, 'UTF-8');

        echo <<<HTML
            <h1>Osztály módosítása</h1>

            <form method="post" action="index.php?view=classes">
                <input type="hidden" name="id" value="{$id}">

                <label>Új év:</label><br>
                <input type="text" name="year" value="{$year}"><br><br>
                <label>Új évfolyam:</label><br>
                <input type="text" name="grade" value="{$grade}"><br><br>
                <label>Új osztály:</label><br>
                <input type="text" name="letter" value="{$letter}"><br><br>


                <button type="submit" name="update-class">Mentés</button>
                <a href="index.php?view=classes">Mégse</a>
            </form>
        HTML;
    }
}
